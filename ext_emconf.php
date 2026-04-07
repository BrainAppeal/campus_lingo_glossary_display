<?php

$EM_CONF['campus_lingo_glossary_display'] = [
    'title' => 'Campus Lingo: Content element for showing glossary entries',
    'description' => '',
    'category' => 'fe',
    'version' => '1.0.0',
    'state' => 'stable',
    'author' => 'Brain Appeal DEV Team',
    'author_email' => 'testing@brain-appeal.com',
    'author_company' => 'Brain Appeal GmbH',
    'constraints' => [
        'depends' => [
            'typo3' => '12.4.0-13.4.999',
            'campus_lingo' => '3.0.0-4.99.99',
            'php' => '8.1-8.5.999'
        ],
        'conflicts' => [
        ],
        'suggests' => [
        ],
    ],
    'autoload' => [
        'psr-4' => ['BrainAppeal\\CampusLingoGlossaryDisplay\\' => 'Classes']
    ],
];
