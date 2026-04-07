# TYPO3 EXT:campus_lingo_glossary_display #
© 2026 [Brain Appeal GmbH, Mannheim](https://www.brain-appeal.com)  
This documentation is for EXT:campus_lingo_glossary_display 1.0.x
<br>Last Modified: 2026-04-07


## What is EXT:campus_lingo_glossary_display for? ##

* Provides a content element for displaying glossary entries managed by [EXT:campus_lingo](https://www.brain-appeal.com).
* Renders all glossary entries grouped by language pair (source language → target language) as sortable tables.
* Seamlessly integrates with the TYPO3 backend: the content element can be added like any other content element via the "New Content Element" wizard.


## Requirements ##

* [ ] PHP 8.1–8.5
* [ ] TYPO3 CMS 12.4 LTS or 13.4 LTS
* [ ] EXT:campus_lingo must be installed and configured


## How do I get set up? ##

1. Install the extension via Composer:
   ```bash
   composer require brainappeal/campus_lingo_glossary_display
   ```
2. Include the **static TypoScript template** "Campus Lingo Glossary Display" in your site's TypoScript template record.  
   Alternatively, for TYPO3 v13 site sets, activate the set **"EXT:campus_lingo_glossary_display :: Basic Setup"** in your site configuration.
3. Add the content element **"Campus Lingo glossary"** (`cl_glossary`) to any page via the backend page module.


## Content Element ##

The extension registers the content type `cl_glossary` for `tt_content`. When placed on a page it:

1. Queries all entries from the `tx_campus_lingo_glossary_entry` table (provided by EXT:campus_lingo).
2. Groups them by language pair (e.g. *EN → DE*, *EN → FR*).
3. Renders each group as a table with columns **Source text** and **Translation**, sorted alphabetically by source value.

> **Note:** If EXT:campus_lingo is not installed, the content element will not output any content.


## Customization ##

### Fluid Templates ###

The default Fluid template is located at:

```
EXT:campus_lingo_glossary_display/Resources/Private/Templates/Content/CampusLingoGlossary.html
```

You can override it by adding your own `templateRootPaths` in TypoScript:

```typoscript
tt_content.cl_glossary.templateRootPaths.30 = EXT:your_sitepackage/Resources/Private/Templates/Content/
```

### ViewHelper ###

The extension ships a custom ViewHelper that fetches the glossary data:

```
BrainAppeal\CampusLingoGlossaryDisplay\ViewHelpers\GetCampusLingoGlossaryViewHelper
```

Usage in Fluid templates:

```html
<html xmlns:clgd="http://typo3.org/ns/BrainAppeal/CampusLingoGlossaryDisplay/ViewHelpers"
      data-namespace-typo3-fluid="true">

<f:variable name="glossaries" value="{clgd:getCampusLingoGlossary()}"/>
```

The ViewHelper returns an associative array keyed by language pair (e.g. `en-de`) with the following structure:

| Key              | Type   | Description                          |
|------------------|--------|--------------------------------------|
| `sourceLanguage` | string | Source language code                 |
| `targetLanguage` | string | Target language code                 |
| `entries`        | array  | List of glossary entries             |
| `entries[].sourceValue` | string | Term in the source language  |
| `entries[].targetValue` | string | Translated term              |


## Support ##

If you have any questions, please contact us via our [ticket system](https://projekte.brain-appeal.com) or your contact person at [Brain Appeal GmbH, Mannheim](https://www.brain-appeal.com).  
In case you don't have a login or contact person you can reach us via [email](mailto:service@brain-appeal.com).

