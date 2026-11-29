<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Filament\Pages\GeneralSettings;
use App\Filament\Pages\LicenseSettings;
use App\Filament\Pages\SeoSettings;
use App\Filament\Resources\Pages\CreateArticle;
use App\Filament\Resources\Pages\EditArticle;
use App\Filament\Resources\Pages\ListArticles;
use App\Filament\Resources\Pages\ManageComments;
use App\Filament\Resources\Pages\ManageNotes;
use App\Filament\Resources\Pages\ManageSites;
use App\Filament\Resources\Pages\ManageSocialiteClients;
use App\Filament\Resources\Pages\ManageUsers;
use App\Filament\Resources\UserResource;
use App\Models\Article;
use App\Models\ArticleHistory;
use App\Models\ArticleTag;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Config;
use App\Models\Note;
use App\Models\Site;
use App\Models\SocialiteClient;
use App\Models\SocialiteUser;
use App\Models\Tag;
use App\Models\User;
use App\Support\AdminUpload;
use Filament\Actions\Testing\TestAction;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\TestCase;

class AdminPanelTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Bus::fake();
        Notification::fake();
        config(['scout.driver' => null]);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        Filament::bootCurrentPanel();
        $this->actingAs(User::findOrFail(1), 'admin');
    }

    public static function adminPages(): array
    {
        $paths = [
            '', '/articles', '/articles/create', '/categories', '/tags', '/comments',
            '/navs', '/friends', '/notes', '/open-sources', '/sites', '/users',
            '/socialite-users', '/socialite-clients', '/seo-settings', '/email-settings',
            '/qq-settings', '/sharing-settings', '/social-links-settings', '/search-settings',
            '/license-settings', '/general-settings', '/aliyun-settings', '/tencent-settings',
            '/baidu-settings', '/sentry-settings',
        ];

        return array_merge(...array_map(
            fn (string $locale): array => array_map(fn (string $path): array => [$locale, $path], $paths),
            ['zh-CN', 'en', 'fr', 'ru'],
        ));
    }

    #[DataProvider('adminPages')]
    public function testAdminPagesRender(string $locale, string $path): void
    {
        app()->setLocale($locale);
        $this->get('/admin' . $path)->assertOk()->assertDontSeeText('admin.');
    }

    public function testGuestsAndBlogVisitorsCannotAccessThePanel(): void
    {
        auth('admin')->logout();
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();

        $this->actingAs(SocialiteUser::findOrFail(1), 'socialite');
        $this->get('/admin/articles')->assertRedirect('/admin/login');
        static::assertFalse((new User())->canAccessPanel(Filament::getPanel('admin')));
        static::assertFalse(User::onlyTrashed()->firstOrFail()->canAccessPanel(Filament::getPanel('admin')));
    }

    public function testExistingAdministratorCanLogInAndWrongPasswordIsRejected(): void
    {
        auth('admin')->logout();
        $user = User::create(['name' => 'Panel Admin', 'email' => 'panel-admin@example.com', 'password' => 'test-password-123']);

        Livewire::test(Login::class)->fillForm(['email' => $user->email, 'password' => 'wrong'])
            ->call('authenticate')->assertHasFormErrors(['email']);
        $this->assertGuest('admin');

        Livewire::test(Login::class)->fillForm(['email' => $user->email, 'password' => 'test-password-123'])
            ->call('authenticate')->assertHasNoFormErrors();
        $this->assertAuthenticatedAs($user, 'admin');
    }

    public function testArticleCreationEditingAndRecycleBinPreserveModelLogic(): void
    {
        $tags = Tag::limit(2)->pluck('id')->all();
        $data = [
            'title'    => 'Filament article', 'category_id' => Category::firstOrFail()->id,
            'author'   => 'Admin', 'keywords' => 'filament', 'tag_ids' => [$tags[0]],
            'markdown' => '# First article', 'description' => '', 'cover' => '', 'is_top' => true,
        ];

        Livewire::test(CreateArticle::class)->fillForm($data)->call('create')->assertHasNoFormErrors();
        $article = Article::where('title', $data['title'])->firstOrFail();
        static::assertStringContainsString('<h1>First article</h1>', $article->html);
        static::assertNotEmpty($article->description);
        static::assertSame('/uploads/article/default.jpg', $article->cover);
        static::assertSame([$tags[0]], ArticleTag::where('article_id', $article->id)->pluck('tag_id')->all());

        Livewire::test(EditArticle::class, ['record' => $article->id])
            ->assertFormSet(['tag_ids' => [$tags[0]]])
            ->fillForm(['markdown' => '## Updated article', 'tag_ids' => [$tags[1]]])->call('save')->assertHasNoFormErrors();

        static::assertStringContainsString('<h2>Updated article</h2>', $article->fresh()->html);
        static::assertSame([$tags[1]], ArticleTag::where('article_id', $article->id)->pluck('tag_id')->all());
        static::assertTrue(ArticleHistory::where('article_id', $article->id)->where('markdown', '## Updated article')->exists());

        Livewire::test(ListArticles::class)->callAction(TestAction::make('delete')->table($article));
        $this->assertSoftDeleted($article);
        static::assertSame(0, ArticleTag::where('article_id', $article->id)->count());

        Livewire::test(ListArticles::class)->filterTable('trashed', true)
            ->callAction(TestAction::make('restore')->table($article));
        $this->assertNotSoftDeleted($article);
        static::assertSame(1, ArticleTag::where('article_id', $article->id)->count());
    }

    public function testArticleFormRejectsMissingFieldsAndInvalidRelatedRecords(): void
    {
        Livewire::test(CreateArticle::class)->fillForm(['title' => '', 'markdown' => ''])
            ->call('create')->assertHasFormErrors(['title' => 'required', 'markdown' => 'required', 'tag_ids' => 'required']);

        Livewire::test(CreateArticle::class)->fillForm([
            'title'  => 'Invalid references', 'category_id' => 999999, 'tag_ids' => [999999],
            'author' => 'Admin', 'keywords' => 'test', 'markdown' => 'Body',
        ])->call('create')->assertHasFormErrors(['category_id', 'tag_ids.0']);
    }

    public function testNoteActionsSupportCreateEditDeleteRestoreAndForceDelete(): void
    {
        Livewire::test(ManageNotes::class)->callAction('create', data: ['content' => 'New panel note'])->assertHasNoActionErrors();
        $note = Note::where('content', 'New panel note')->firstOrFail();

        Livewire::test(ManageNotes::class)->callAction(TestAction::make('edit')->table($note), data: ['content' => 'Edited panel note'])
            ->assertHasNoActionErrors();
        static::assertSame('Edited panel note', $note->fresh()->content);

        Livewire::test(ManageNotes::class)->callAction(TestAction::make('delete')->table($note));
        $this->assertSoftDeleted($note);
        Livewire::test(ManageNotes::class)->filterTable('trashed', true)->callAction(TestAction::make('restore')->table($note));
        $this->assertNotSoftDeleted($note);
        $note->delete();
        Livewire::test(ManageNotes::class)->filterTable('trashed', true)->callAction(TestAction::make('forceDelete')->table($note));
        $this->assertModelMissing($note);
    }

    public function testCommentModerationDoesNotAllowCreatingComments(): void
    {
        $comment = Comment::firstOrFail();
        Livewire::test(ManageComments::class)->assertActionHidden('create')
            ->callAction(TestAction::make('edit')->table($comment), data: ['content' => 'Moderated comment', 'is_audited' => true])
            ->assertHasNoActionErrors();
        static::assertSame(1, (int) $comment->fresh()->is_audited);
        static::assertSame('Moderated comment', $comment->fresh()->content);
    }

    public function testAdministratorPasswordsAreHashedAndEmptyEditKeepsExistingPassword(): void
    {
        Livewire::test(ManageUsers::class)->callAction('create', data: [
            'name' => 'New admin', 'email' => 'filament@example.com', 'password' => 'secret-password-123',
        ])->assertHasNoActionErrors();

        $user = User::where('email', 'filament@example.com')->firstOrFail();
        $hash = $user->password;
        static::assertTrue(Hash::check('secret-password-123', $hash));

        Livewire::test(ManageUsers::class)->callAction(TestAction::make('edit')->table($user), data: [
            'name' => 'Updated admin', 'email' => $user->email, 'password' => '',
        ])->assertHasNoActionErrors();
        static::assertSame($hash, $user->fresh()->password);

        Livewire::test(ManageUsers::class)->assertActionHidden(TestAction::make('delete')->table(User::findOrFail(1)));
        static::assertFalse(UserResource::canDelete(User::findOrFail(1)));
    }

    public function testThirdPartyLoginCredentialsCanBeUpdatedWithoutRenamingPlatform(): void
    {
        $client = SocialiteClient::firstOrFail();
        Livewire::test(ManageSocialiteClients::class)->assertActionHidden('create')
            ->callAction(TestAction::make('edit')->table($client), data: ['client_id' => 'new-client', 'client_secret' => 'new-secret'])
            ->assertHasNoActionErrors();
        static::assertSame('new-secret', $client->fresh()->client_secret);
        static::assertSame($client->name, $client->fresh()->name);
    }

    public function testAdminCanAddAndApproveASiteWithoutASocialiteOwner(): void
    {
        Livewire::test(ManageSites::class)->callAction('create', data: [
            'name' => 'Panel site', 'url' => 'https://panel.example.com', 'description' => 'Site description', 'sort' => 5, 'audit' => false,
        ])->assertHasNoActionErrors();
        $site = Site::where('name', 'Panel site')->firstOrFail();
        static::assertSame(5, (int) $site->sort);

        Livewire::test(ManageSites::class)->callAction(TestAction::make('edit')->table($site), data: ['audit' => true])
            ->assertHasNoActionErrors();
        static::assertSame(1, (int) $site->fresh()->audit);
    }

    public function testSettingsUpdateByNameAndIgnoreUnregisteredKeys(): void
    {
        $originalEmail = Config::where('name', 'mail.from.address')->firstOrFail()->value;
        Livewire::test(SeoSettings::class)->fillForm(['app_name' => 'Filament Blog', 'bjyblog_seo_use_slug' => 'true'])
            ->set('data.mail_from_address', 'injected@example.com')->call('save')->assertHasNoFormErrors();
        static::assertSame('Filament Blog', Config::where('name', 'app.name')->firstOrFail()->value);
        static::assertSame('true', Config::where('name', 'bjyblog.seo.use_slug')->firstOrFail()->value);
        static::assertSame($originalEmail, Config::where('name', 'mail.from.address')->firstOrFail()->value);

        Livewire::test(GeneralSettings::class)->fillForm(['bjyblog_upload_disks' => ['public', 'oss_uploads']])
            ->call('save')->assertHasNoFormErrors();
        static::assertSame(['public', 'oss_uploads'], Config::where('name', 'bjyblog.upload_disks')->firstOrFail()->value);

        Livewire::test(LicenseSettings::class)->fillForm([
            'bjyblog_licenses_allow_adaptation' => '', 'bjyblog_licenses_allow_commercial' => '',
        ])->call('save')->assertHasNoFormErrors();
        static::assertSame('', Config::where('name', 'bjyblog.licenses.allow_commercial')->firstOrFail()->value);
    }

    public function testImageUploadUsesAllConfiguredDisksAndExistingPublicPaths(): void
    {
        Storage::fake('public');
        Storage::fake('oss_uploads');
        config(['bjyblog.upload_disks' => ['public', 'oss_uploads']]);
        $path = AdminUpload::store(UploadedFile::fake()->image('cover.png'));

        static::assertStringStartsWith('/uploads/article/', $path);
        Storage::disk('public')->assertExists(ltrim($path, '/'));
        Storage::disk('oss_uploads')->assertExists(ltrim($path, '/'));
    }

    public function testFilamentTranslationsSupportTheBlogsLocale(): void
    {
        static::assertSame('登录', __('filament-panels::auth/pages/login.form.actions.authenticate.label'));
        static::assertSame('创建文章', __('filament-actions::create.single.label', ['label' => '文章']));
        static::assertSame('编辑', __('filament-actions::edit.single.label'));
        static::assertSame('删除', __('filament-actions::delete.single.label'));
    }

    public static function blogLocales(): array
    {
        return [
            ['en', 'Home', 'Sign in', 'New Article', 'Edit', 'Save changes', 'Cancel', 'Website language'],
            ['fr', 'Accueil', 'Connexion', 'Créer', 'Modifier', 'Sauvegarder les modifications', 'Annuler', 'Langue du site'],
            ['ru', 'Главная', 'Войти', 'Создать', 'Изменить', 'Сохранить', 'Отмена', 'Язык сайта'],
            ['zh-CN', '首页', '登录', '创建文章', '编辑', '保存', '取消', '网站语言'],
        ];
    }

    #[DataProvider('blogLocales')]
    public function testAdminFollowsTheWebsiteLanguage(
        string $locale,
        string $home,
        string $login,
        string $create,
        string $edit,
        string $save,
        string $cancel,
        string $language,
    ): void {
        app()->setLocale($locale);

        auth('admin')->logout();
        $this->get('/admin/login')->assertOk()->assertSee($login);
        static::assertSame($locale, app()->getLocale());

        $this->actingAs(User::findOrFail(1), 'admin');
        $this->get('/admin')->assertOk()->assertSee($home)->assertDontSeeText('admin.');
        $response = $this->get('/admin/articles')->assertOk()
            ->assertSee($create)->assertSee($edit)->assertDontSee('New 文章')->assertDontSeeText('admin.');

        if ($locale === 'zh-CN') {
            $response->assertSee('当前显示第')->assertSee('条结果');
        } else {
            $response->assertDontSee('创建文章')->assertDontSee('回收站')->assertDontSee('网站设置');
        }

        $this->get('/admin/articles/create')->assertOk()->assertSee($cancel)->assertDontSeeText('admin.');
        $this->get('/admin/articles/' . Article::firstOrFail()->id . '/edit')
            ->assertOk()->assertSee($save)->assertSee($cancel)->assertDontSeeText('admin.');
        $this->get('/admin/general-settings')->assertOk()->assertSee($language)->assertDontSeeText('admin.');

        static::assertSame($locale, app()->getLocale());
    }

    public function testChangingTheWebsiteLanguageSavesAndReloadsTheSettingsPage(): void
    {
        app()->setLocale('en');

        Livewire::test(GeneralSettings::class)->fillForm(['app_locale' => 'fr'])
            ->call('save')->assertHasNoFormErrors()->assertRedirect(GeneralSettings::getUrl());

        static::assertSame('fr', Config::where('name', 'app.locale')->firstOrFail()->value);

        app(\App\Providers\ComposerServiceProvider::class, ['app' => $this->app])->boot();
        app()->setLocale(config('app.locale'));
        $this->get('/admin')->assertOk()->assertSee('Accueil')->assertSee('Gestion du contenu');
        $this->get('/admin/articles')->assertOk()->assertSee('Créer')->assertSee('Modifier');
    }

    public function testChineseAdminUsesPackagePluralsAndExistingBlogTranslations(): void
    {
        app()->setLocale('zh-CN');

        static::assertSame('操作', trans_choice('filament-tables::table.columns.actions.label', 2));
        static::assertSame('2 条结果', trans_choice('filament-tables::table.result_count', 2));
        static::assertSame('当前显示第 1 条到第 2 条，共 2 条', trans_choice(
            'filament::components/pagination.overview',
            2,
            ['first' => 1, 'last' => 2, 'total' => 2],
        ));
        static::assertSame('请先删除使用了此分类的文章', translate('Please delete articles with this category first'));

        static::assertSame('邮箱 不能为空。', validator(
            ['email' => ''],
            ['email' => 'required'],
            [],
            ['email' => '邮箱'],
        )->errors()->first('email'));
    }

    public static function createForms(): array
    {
        return [
            ['Categories', 'Category', ['name' => 'Panel category', 'slug' => 'panel-category', 'keywords' => 'test', 'description' => 'Test category', 'sort' => 2]],
            ['Tags', 'Tag', ['name' => 'Panel tag', 'slug' => 'panel-tag', 'keywords' => 'test', 'description' => 'Test tag']],
            ['Navs', 'Nav', ['name' => 'Panel navigation', 'url' => '/notes', 'sort' => 3]],
            ['Friends', 'Friend', ['name' => 'Panel friend', 'url' => 'https://friend.example.com', 'sort' => 4]],
            ['OpenSources', 'OpenSource', ['name' => 'example/repository', 'type' => 2, 'sort' => 5]],
        ];
    }

    #[DataProvider('createForms')]
    public function testResourceFormsCreateAndEditRecords(string $page, string $model, array $data): void
    {
        $page  = 'App\\Filament\\Resources\\Pages\\Manage' . $page;
        $model = 'App\\Models\\' . $model;
        Livewire::test($page)->callAction('create', data: $data)->assertHasNoActionErrors();
        $record = $model::where('name', $data['name'])->firstOrFail();
        Livewire::test($page)->callAction(TestAction::make('edit')->table($record), data: ['name' => 'Updated name'])
            ->assertHasNoActionErrors();
        static::assertSame('Updated name', $record->fresh()->name);
    }

    public function testBulkDeletionProtectsCurrentAdminAndDeletesOtherSelectedAdmins(): void
    {
        $other = User::create(['name' => 'Other admin', 'email' => 'bulk@example.com', 'password' => 'secret-password-123']);
        Livewire::test(ManageUsers::class)->selectTableRecords([1, $other->id])
            ->callAction(TestAction::make('delete')->table()->bulk());

        $this->assertNotSoftDeleted(User::findOrFail(1));
        $this->assertSoftDeleted($other);
    }

    public function testCoverAndQrCodeUploadActionsPopulateTheirFormFields(): void
    {
        Storage::fake('public');
        config(['bjyblog.upload_disks' => ['public']]);

        $articlePage = Livewire::test(CreateArticle::class)
            ->callAction(TestAction::make('uploadCover')->schemaComponent('cover'), data: [
                'image' => UploadedFile::fake()->image('cover.png'),
            ])->assertHasNoActionErrors();
        static::assertStringStartsWith('/uploads/article/', $articlePage->get('data.cover'));

        $settingsPage = Livewire::test(\App\Filament\Pages\QqSettings::class)
            ->callAction(TestAction::make('uploadQrCode')->schemaComponent('bjyblog_qq_qun_or_code'), data: [
                'image' => UploadedFile::fake()->image('qr.png'),
            ])->assertHasNoActionErrors();
        static::assertStringStartsWith('/uploads/images/', $settingsPage->get('data.bjyblog_qq_qun_or_code'));
    }
}
