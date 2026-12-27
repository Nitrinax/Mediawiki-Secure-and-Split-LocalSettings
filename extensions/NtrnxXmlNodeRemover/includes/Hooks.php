<?php
declare( strict_types = 1 );

namespace Ntrnx\XmlNodeRemover;

use DOMDocument;
use DOMXPath;
use MediaWiki\Output\OutputPage;
use MediaWiki\Skin\Skin;

class Hooks {

	public static function onBeforePageDisplay( OutputPage $out, Skin $skin ): void {
		if ( $out->getUser()->isRegistered() ) {
			return;
		}

		$action = $out->getRequest()->getVal( 'action' );
		if ( !in_array( $action, [ 'edit', 'submit' ], true ) ) {
			return;
		}

		$removeReasonGroup = !empty( $GLOBALS['wgNtrnxRemoveSourcecodeViewReasonGroupNode'] );
		$removeTemplateGroup = !empty( $GLOBALS['wgNtrnxRemoveSourcecodeViewTemplateGroupNode'] );

		$classes = [];
		if ( $removeReasonGroup ) {
			$classes[] = 'permissions-errors';
		}
		if ( $removeTemplateGroup ) {
			$classes[] = 'templatesUsed';
		}
		if ( $classes === [] ) {
			return;
		}

		$html = $out->getHTML();
		if ( $html === '' ) {
			return;
		}

		$dom = new DOMDocument();
		libxml_use_internal_errors( true );
		$dom->loadHTML( '<?xml encoding="utf-8" ?><div id="ntrnx-wrapper">' . $html . '</div>' );
		libxml_clear_errors();

		$xpath = new DOMXPath( $dom );

		// 1. Remove configured classes
		$conditions = [];
		foreach ( $classes as $class ) {
			$conditions[] = sprintf(
				'contains(concat(" ", normalize-space(@class), " "), " %s ")',
				$class
			);
		}
		$query = '//*[' . implode( ' or ', $conditions ) . ']';

		$nodes = $xpath->query( $query );
		if ( $nodes !== false ) {
			foreach ( array_reverse( iterator_to_array( $nodes ) ) as $node ) {
				if ( $node->parentNode !== null ) {
					$node->parentNode->removeChild( $node );
				}
			}
		}

		// 2. Remove the first <p> and the immediately following <hr> only if ReasonGroup is active
		$wrapperNodes = $xpath->query( '//div[@id="ntrnx-wrapper"]' );
		$wrapper = $wrapperNodes !== false ? $wrapperNodes->item( 0 ) : null;
		if ( $wrapper !== null ) {
			if ( $removeReasonGroup ) {
				$firstP = $wrapper->getElementsByTagName( 'p' )->item( 0 );
				if ( $firstP !== null && $firstP->parentNode !== null ) {
					$next = $firstP->nextSibling;
					while ( $next !== null && $next->nodeType !== XML_ELEMENT_NODE ) {
						$next = $next->nextSibling;
					}
					if ( $next !== null && strtolower( $next->nodeName ) === 'hr' ) {
						$next->parentNode->removeChild( $next );
					}
					$firstP->parentNode->removeChild( $firstP );
				}
			}

			$result = '';
			foreach ( $wrapper->childNodes as $child ) {
				$result .= $dom->saveHTML( $child );
			}

			$out->clearHTML();
			$out->addHTML( $result );
		}
	}
}

