<?php

declare(strict_types=1);

use Baijunyao\PhpCsFixer\Config;
use PhpCsFixer\Finder;

$finder = Finder::create()
    ->notPath('app/Console/Kernel.php')
    ->notPath('app/Http/Kernel.php')
    ->exclude('bootstrap')
    ->exclude('config')
    ->exclude('database/factories')
    ->exclude('public')
    ->exclude('resources')
    ->exclude('storage')
    ->notPath('_ide_helper.php')
    ->notPath('_ide_helper_models.php')
    ->notPath('server.php')
    ->in(__DIR__);

$config = (new Config())->setFinder($finder);

return $config->setRules(array_replace($config->getRules(), [
    'new_with_parentheses'       => ['anonymous_class' => true],
    'fully_qualified_strict_types' => ['phpdoc_tags' => []],
    'static_lambda'              => false,
    'no_useless_else'            => false,
    'modernize_strpos'           => false,
    'no_superfluous_phpdoc_tags' => [
        'allow_mixed'         => true,
        'allow_unused_params' => true,
        'remove_inheritdoc'   => false,
    ],
    'trailing_comma_in_multiline' => ['elements' => ['arrays']],
]));
