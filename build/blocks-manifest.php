<?php
// This file is generated. Do not modify it manually.
return array(
	'action-divider' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 2,
		'name' => 'planet4-child-theme-switzerland/action-divider',
		'title' => 'Action Divider',
		'description' => 'Divider Block with Donation Button',
		'category' => 'gpch',
		'icon' => 'minus',
		'keywords' => array(
			'action',
			'divider'
		),
		'textdomain' => 'planet4-child-theme-switzerland',
		'editorScript' => 'file:./index.js',
		'editorStyle' => array(
			'file:./index.css',
			'dashicons'
		),
		'style' => array(
			'file:./style-index.css',
			'wp-block-button',
			'wp-block-buttons'
		),
		'viewScript' => 'file:./view.js',
		'render' => 'file:./render.php',
		'attributes' => array(
			'text' => array(
				'type' => 'string',
				'default' => 'Unsere Arbeit wird durch Spenden ermöglicht.'
			),
			'actionLink' => array(
				'type' => 'object'
			),
			'icon' => array(
				'type' => 'string',
				'default' => 'no-icon'
			),
			'showQuestion' => array(
				'type' => 'boolean',
				'default' => false
			),
			'question' => array(
				'type' => 'string',
				'default' => ''
			),
			'yesText' => array(
				'type' => 'string',
				'default' => 'Yes'
			),
			'noText' => array(
				'type' => 'string',
				'default' => 'No'
			),
			'negativeText' => array(
				'type' => 'string',
				'default' => ''
			),
			'showFeedbackForm' => array(
				'type' => 'boolean',
				'default' => false
			),
			'formId' => array(
				'type' => 'integer',
				'default' => 0
			)
		)
	),
	'events' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 2,
		'name' => 'planet4-child-theme-switzerland/events',
		'title' => 'GPCH Events',
		'description' => 'GPCH Events',
		'category' => 'gpch',
		'icon' => 'calendar',
		'keywords' => array(
			'events',
			'agenda'
		),
		'textdomain' => 'planet4-child-theme-switzerland',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php',
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'eventCount' => array(
				'type' => 'integer',
				'default' => 4
			),
			'display' => array(
				'type' => 'string',
				'default' => 'upcoming'
			),
			'order' => array(
				'type' => 'string',
				'default' => 'asc'
			),
			'tags' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'integer'
				)
			),
			'ignoreTags' => array(
				'type' => 'boolean',
				'default' => false
			),
			'selectPosts' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'integer'
				)
			),
			'noEventsText' => array(
				'type' => 'string',
				'default' => ''
			),
			'noEventsTextIsPlain' => array(
				'type' => 'boolean',
				'default' => false
			)
		)
	),
	'food-quiz' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'planet4-child-theme-switzerland/food-quiz',
		'version' => '0.1.0',
		'title' => 'Food Quiz',
		'category' => 'gpch',
		'icon' => 'carrot',
		'description' => 'CCC Interactive Food Quiz',
		'keywords' => array(
			'food',
			'quiz',
			'interactive'
		),
		'example' => array(
			
		),
		'supports' => array(
			'inserter' => true,
			'html' => false,
			'anchor' => true,
			'color' => array(
				'background' => false,
				'text' => false
			),
			'multiple' => false
		),
		'providesContext' => array(
			'planet4-child-theme-switzerland/food-quiz-tier-labels' => 'tierLabels'
		),
		'textdomain' => 'planet4-child-theme-switzerland',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js',
		'attributes' => array(
			'breakfastMeals' => array(
				'type' => 'array',
				'default' => array(
					array(
						'title' => 'Breakfast 1',
						'score' => 10,
						'imageUrl' => ''
					),
					array(
						'title' => 'Breakfast 2',
						'score' => 20,
						'imageUrl' => ''
					),
					array(
						'title' => 'Breakfast 3',
						'score' => 30,
						'imageUrl' => ''
					),
					array(
						'title' => 'Breakfast 4',
						'score' => 40,
						'imageUrl' => ''
					)
				)
			),
			'lunchMeals' => array(
				'type' => 'array',
				'default' => array(
					array(
						'title' => 'Lunch 1',
						'score' => 20,
						'imageUrl' => ''
					),
					array(
						'title' => 'Lunch 2',
						'score' => 40,
						'imageUrl' => ''
					),
					array(
						'title' => 'Lunch 3',
						'score' => 60,
						'imageUrl' => ''
					),
					array(
						'title' => 'Lunch 4',
						'score' => 80,
						'imageUrl' => ''
					)
				)
			),
			'dinnerMeals' => array(
				'type' => 'array',
				'default' => array(
					array(
						'title' => 'Dinner 1',
						'score' => 20,
						'imageUrl' => ''
					),
					array(
						'title' => 'Dinner 2',
						'score' => 40,
						'imageUrl' => ''
					),
					array(
						'title' => 'Dinner 3',
						'score' => 60,
						'imageUrl' => ''
					),
					array(
						'title' => 'Dinner 4',
						'score' => 80,
						'imageUrl' => ''
					)
				)
			),
			'drinks' => array(
				'type' => 'array',
				'default' => array(
					array(
						'title' => 'Drink 1',
						'score' => 3
					),
					array(
						'title' => 'Drink 2',
						'score' => 5
					),
					array(
						'title' => 'Drink 3',
						'score' => 5
					),
					array(
						'title' => 'Drink 4',
						'score' => 8
					)
				)
			),
			'tierLabels' => array(
				'type' => 'array',
				'default' => array(
					'Low',
					'Low-Medium',
					'Medium',
					'Medium-High',
					'High'
				)
			),
			'tierThresholds' => array(
				'type' => 'array',
				'default' => array(
					100,
					200,
					300,
					400,
					null
				)
			)
		)
	),
	'magazine-layout' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'planet4-child-theme-switzerland/magazine-layout',
		'title' => 'Magazine Layout',
		'category' => 'gpch',
		'icon' => 'grid-view',
		'description' => 'Arrange magazine articles and calls to action in a grid.',
		'textdomain' => 'planet4-child-theme-switzerland',
		'supports' => array(
			'html' => false,
			'multiple' => false
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css'
	),
	'magazine-tile' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'planet4-child-theme-switzerland/magazine-tile',
		'title' => 'Magazine Tile',
		'category' => 'gpch',
		'icon' => 'format-image',
		'description' => 'Display an article or call to action in a magazine layout.',
		'textdomain' => 'planet4-child-theme-switzerland',
		'parent' => array(
			'planet4-child-theme-switzerland/magazine-layout'
		),
		'usesContext' => array(
			'postId'
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'postId' => array(
				'type' => 'number',
				'default' => 0
			),
			'type' => array(
				'type' => 'string',
				'default' => 'article'
			),
			'size' => array(
				'type' => 'string',
				'default' => '1x1'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'p2p-share' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 2,
		'name' => 'planet4-child-theme-switzerland/p2p-share',
		'title' => 'P2P Share',
		'category' => 'gpch',
		'icon' => 'share',
		'textdomain' => 'planet4-gpch-plugin-blocks',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js',
		'render' => 'file:./render.php',
		'attributes' => array(
			'step1Title' => array(
				'type' => 'string',
				'default' => 'How many people can you motivate to also sign the petition?'
			),
			'showDonation' => array(
				'type' => 'boolean',
				'default' => false
			),
			'donationButtonText' => array(
				'type' => 'string',
				'default' => 'I prefer to make a donation'
			),
			'donationButtonBehavior' => array(
				'type' => 'string'
			),
			'donationAnchor' => array(
				'type' => 'string',
				'default' => ''
			),
			'step2Title' => array(
				'type' => 'string',
				'default' => 'How will you be able to reach your friends best?'
			),
			'shareText' => array(
				'type' => 'string',
				'default' => 'I just signed this petition, it\'s a very important topic. Click here to sign it also: '
			),
			'shareTextShort' => array(
				'type' => 'string',
				'default' => 'I just signed this petition, it\'s a very important topic. Click here to sign it also: '
			),
			'shareLink' => array(
				'type' => 'object'
			),
			'utmMedium' => array(
				'type' => 'string',
				'default' => 'p2p'
			),
			'utmCampaign' => array(
				'type' => 'string'
			),
			'whatsAppSmsCTA' => array(
				'type' => 'string',
				'default' => 'Thank you for sharing on WhatsApp! Click this link, you will be able to edit the message before sending it: '
			),
			'telegramSmsCTA' => array(
				'type' => 'string',
				'default' => 'Thank you for sharing on Telegram! Click this link, you will be able to edit the message before sending it: '
			),
			'threemaMessage' => array(
				'type' => 'string',
				'default' => 'Thank you for sharing on Threema! Please copy the following message and send it to your friends.'
			),
			'smsMessage' => array(
				'type' => 'string',
				'default' => 'Thank you for sharing by SMS! Please copy the following message and send it to your friends.'
			),
			'signalMessage' => array(
				'type' => 'string',
				'default' => 'Thank you for sharing on Signal! Please copy the following message and send it to your friends.'
			),
			'emailText' => array(
				'type' => 'string',
				'default' => 'Hi, I just signed this petition. Can I ask you to sign it too? CTA_LINK'
			),
			'emailSubject' => array(
				'type' => 'string',
				'default' => 'Help by also signing this petition!'
			),
			'bg_color' => array(
				'type' => 'string',
				'default' => '#000000'
			),
			'text_color' => array(
				'type' => 'string',
				'default' => '#ffffff'
			)
		)
	),
	'year-end-campaign-2026' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'planet4-child-theme-switzerland/year-end-campaign-2026',
		'version' => '0.1.0',
		'title' => 'Year end campaign 2026',
		'category' => 'gpch',
		'icon' => 'visibility',
		'description' => 'Interactive deep-sea animal case files for the 2026 year-end campaign.',
		'keywords' => array(
			'campaign',
			'deep sea',
			'donation',
			'Tatort Tiefsee'
		),
		'supports' => array(
			'inserter' => true,
			'html' => false,
			'anchor' => true,
			'multiple' => false,
			'color' => array(
				'background' => false,
				'text' => false
			)
		),
		'textdomain' => 'planet4-child-theme-switzerland',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js',
		'attributes' => array(
			'eyebrow' => array(
				'type' => 'string',
				'default' => 'Tatort Tiefsee · Dein Schutzauftrag'
			),
			'headline' => array(
				'type' => 'string',
				'default' => 'Wem gibst du eine Stimme?'
			),
			'intro' => array(
				'type' => 'string',
				'default' => 'Wähle das Tier, das deine Spende schützt.'
			),
			'dossierLabel' => array(
				'type' => 'string',
				'default' => 'Falldossier'
			),
			'emptyLabel' => array(
				'type' => 'string',
				'default' => 'Wähle ein Tier, um zu beginnen'
			),
			'ctaTemplate' => array(
				'type' => 'string',
				'default' => '{{name}} schützen'
			),
			'donationNote' => array(
				'type' => 'string',
				'default' => 'Ab CHF 30 · Einmalig oder regelmässig'
			),
			'tamaroAnchorId' => array(
				'type' => 'string',
				'default' => ''
			),
			'creatures' => array(
				'type' => 'array',
				'default' => array(
					array(
						'id' => 'glaskalmar',
						'imageId' => 0,
						'imageUrl' => '',
						'imageAlt' => '',
						'name' => 'Glaskalmar',
						'family' => 'Cranchia scabra',
						'status' => 'missing',
						'location' => 'Nordpazifik',
						'caseNumber' => 'TT-004',
						'description' => 'Nahezu vollständig transparent: Über seine Lebensweise ist fast nichts bekannt. Der Tiefseebergbau bedroht seinen Lebensraum, bevor wir ihn überhaupt kennen.'
					),
					array(
						'id' => 'vampirtintenfisch',
						'imageId' => 0,
						'imageUrl' => '',
						'imageAlt' => '',
						'name' => 'Vampirtintenfisch',
						'family' => 'Vampyroteuthis infernalis',
						'status' => 'endangered',
						'location' => 'Nordpazifik',
						'caseNumber' => 'TT-007',
						'description' => 'Mit leuchtenden Organen navigiert er durch absolute Dunkelheit. Ein fossiles Wunder, 300 Millionen Jahre alt und vom Aussterben bedroht.'
					),
					array(
						'id' => 'fledermausfisch',
						'imageId' => 0,
						'imageUrl' => '',
						'imageAlt' => '',
						'name' => 'Fledermausfisch',
						'family' => 'Ogcocephalus darwini',
						'status' => 'unknown',
						'location' => 'Südostpazifik',
						'caseNumber' => 'TT-012',
						'description' => 'Mit umgebauten Flossen stapft er über den Meeresgrund. Über seine Populationsgrösse wissen wir fast nichts.'
					),
					array(
						'id' => 'meeresengel',
						'imageId' => 0,
						'imageUrl' => '',
						'imageAlt' => '',
						'name' => 'Meeresengel',
						'family' => 'Clione limacina',
						'status' => 'missing',
						'location' => 'Arktische Tiefen',
						'caseNumber' => 'TT-019',
						'description' => 'Dieser Meeresengel treibt durch arktische Tiefen. Sein Habitat verschwindet schneller, als wir forschen können.'
					),
					array(
						'id' => 'schwarzdrachenfisch',
						'imageId' => 0,
						'imageUrl' => '',
						'imageAlt' => '',
						'name' => 'Schwarzdrachenfisch',
						'family' => 'Idiacanthus atlanticus',
						'status' => 'endangered',
						'location' => 'Nordatlantik',
						'caseNumber' => 'TT-028',
						'description' => 'Tiefschwarz, unsichtbar im Dunkeln – mit einem leuchtenden Kinn-Anhängsel als Köder. Ein Meisterjäger, dessen Welt wir bereit sind zu zerstören.'
					)
				)
			)
		)
	),
	'result-tier' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'planet4-child-theme-switzerland/food-quiz-result-tier',
		'version' => '0.1.0',
		'title' => 'Food Quiz Result Tier',
		'category' => 'gpch',
		'parent' => array(
			'planet4-child-theme-switzerland/food-quiz'
		),
		'supports' => array(
			'html' => false
		),
		'usesContext' => array(
			'planet4-child-theme-switzerland/food-quiz-tier-labels'
		),
		'providesContext' => array(
			'planet4-child-theme-switzerland/food-quiz-tier-index' => 'tierIndex'
		),
		'attributes' => array(
			'tierIndex' => array(
				'type' => 'number',
				'default' => 0
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./style.css',
		'style' => 'file:./style-index.css'
	),
	'tier' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'planet4-child-theme-switzerland/food-quiz-tier',
		'version' => '0.1.0',
		'title' => 'Food Quiz Tier',
		'category' => 'gpch',
		'parent' => array(
			'planet4-child-theme-switzerland/food-quiz'
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'tierIndex' => array(
				'type' => 'number',
				'default' => 0
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./style.css',
		'style' => 'file:./style-index.css'
	),
	'result-tier-title' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'planet4-child-theme-switzerland/food-quiz-result-tier-title',
		'version' => '0.1.0',
		'title' => 'Food Quiz Result Tier Title',
		'category' => 'gpch',
		'parent' => array(
			'planet4-child-theme-switzerland/food-quiz-result-tier'
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'usesContext' => array(
			'planet4-child-theme-switzerland/food-quiz-tier-index',
			'planet4-child-theme-switzerland/food-quiz-tier-labels'
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./style.css',
		'style' => 'file:./style-index.css',
		'icon' => 'button'
	)
);
