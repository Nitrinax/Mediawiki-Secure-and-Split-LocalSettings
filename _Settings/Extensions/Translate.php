<?php

# settings for https://www.mediawiki.org/wiki/Extension:Translate

## Basic configuration

/**
 * Language code for message documentation. Suggested values are qqq or info.
 * If set to false (default), message documentation feature is disabled.
 */
$wgTranslateDocumentationLanguageCode = 'qqq';

/**
 * If set, displays a warning and does not allow user to move
 * translatable pages having more subpages than this value
 */
$wgTranslatePageMoveLimit = 500;

## Page translation feature

/**
 * Enable page translation feature.
 *
 * Page translation feature allows structured translation of wiki pages
 * with simple markup and automatic tracking of changes.
 *
 * @defgroup PageTranslation Page Translation
 * @see https://www.mediawiki.org/wiki/Help:Extension:Translate/Page_translation_administration
 */
$wgTranslatePageTranslation = true;

/**
 * Number for the Translations namespace. Change this if it conflicts with
 * other namespace in your wiki.
 */
$wgPageTranslationNamespace = 1198;

## Message group configuration

# Globally disable translation into all languages
$wgTranslateDisabledTargetLanguages = [
	'*' => [
		// Blanket disable for all languages ('*') with a reason
		'*' => 'Translation into this language is disabled for this wiki.',
	]
];

# Remove the restriction for following languages
# unset( $wgTranslateDisabledTargetLanguages['*']['en'] ); // is used as base language
unset( $wgTranslateDisabledTargetLanguages['*']['de'] );

?>