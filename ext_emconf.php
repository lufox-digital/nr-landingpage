<?php

/*
 * SPDX-License-Identifier: GPL-2.0-or-later
 * SPDX-FileCopyrightText: Lufox Digital GmbH
 */

$EM_CONF[$_EXTKEY] = [
    'title' => 'Landing Page Generator',
    'description' => 'Generate landing pages with an LLM in a step-by-step backend wizard.',
    'category' => 'module',
    'author' => 'Lufox Digital GmbH',
    'author_email' => 'info@lufox.de',
    'author_company' => 'Lufox Digital GmbH',
    'state' => 'beta',
    'version' => '0.10.2',
    'constraints' => [
        'depends' => [
            'php' => '8.2.0-8.99.99',
            'typo3' => '13.4.0-14.3.99',
            'nr_llm' => '0.54.0-0.56.99',
        ],
        'suggests' => [
            'workspaces' => '',
        ],
    ],
];
