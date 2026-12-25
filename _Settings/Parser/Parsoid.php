<?php

# settings for Parsoid Parser
# https://www.mediawiki.org/wiki/Parsoid

# With the default value true, the wikitext of pages is parsed with Parsoid, both for rendering and for updating the links tables after an edit. 
$wgUseParsoidParser = false;

# This configuration parameter determines the parser for these jobs: 
$wgUseParsoidLinksUpdate = false;

# Selects the parser for the wikitext of interface messages: 
$wgUseParsoidMessages = false;

# With the default value false, Parsoid output is stored together with legacy parser output in the parser cache. With true, the parser output is kept in a separate part of the parser cache, as in earlier versions of MediaWiki. It does not change which parser is used. 
$wgSplitParsoidParserCache = false;

?>