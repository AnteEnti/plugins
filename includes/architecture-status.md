# AnteEnti Telugu Q&A UI — Architecture Status

This file tracks the current architecture refactor status for the AnteEnti Telugu Q&A UI custom plugin.

Plugin location:

wp-content/plugins/anteenti-telugu-qa-ui/

---

## Current Architecture Direction

The project is being moved from a simple template/CSS structure:

Pages
↓
Templates
↓
CSS

To a cleaner component-based structure:

Pages
↓
Templates
↓
Components
↓
Connectors
↓
Data Sources

---

## Core Rule

All customizations must remain inside the custom plugin.

Do not edit:

- WordPress core
- Neve theme files
- AnsPress core files
- BuddyPress core files

Template overrides are allowed only inside the custom plugin.

---

## Current Main Layers

### Pages

WordPress, AnsPress, and BuddyPress decide which page is being loaded.

Examples:

- Questions listing page
- Single question page
- Ask question page
- AnsPress profile page
- BuddyPress profile page
- Tag archive page
- Category archive page

---

### Templates

Templates decide where components should appear.

Current important templates:

- templates/anspress/question-list-item.php
- templates/anspress/answer.php
- templates/anspress/buddypress/question-item.php
- templates/anspress/buddypress/answer-item.php

Templates should avoid collecting raw data directly wherever possible.

---

### Components

Components render reusable UI blocks.

Current components:

- includes/components/question-card.php
- includes/components/answer-card.php
- includes/components/profile-card.php
- includes/components/meta-row.php
- includes/components/pill.php
- includes/components/badge.php
- includes/components/rank.php

Components should receive prepared data and render HTML.

Components should not directly depend on AnsPress or BuddyPress whenever possible.

---

### Connectors

Connectors prepare clean component-ready data.

Current connectors:

- includes/connectors/question-card-connector.php
- includes/connectors/answer-card-connector.php
- includes/connectors/profile-card-connector.php
- includes/connectors/component-test-connector.php

Connectors can talk to data sources.

Connectors should keep components clean and reusable.

---

### Data Sources

Data sources fetch raw data from WordPress, AnsPress, BuddyPress, or future plugins.

Current data sources:

- includes/data-sources/question-data-source.php
- includes/data-sources/answer-data-source.php
- includes/data-sources/profile-data-source.php
- includes/data-sources/anspress-data-source.php

Data sources should not render HTML.

---

## CSS Structure

Component CSS is being moved into:

assets/css/components/

Current component CSS files:

- assets/css/components/question-card.css
- assets/css/components/answer-card.css
- assets/css/components/profile-card.css
- assets/css/components/meta-row.css
- assets/css/components/pill.css
- assets/css/components/badge.css
- assets/css/components/rank.css

Page or shell CSS remains in normal page CSS files.

Examples:

- assets/css/question-cards.css
- assets/css/bp-profile.css
- assets/css/single-question.css
- assets/css/archive.css

Important rule:

Component visual styling should live in component CSS files.
Page layout and plugin/theme override styling should live in page CSS files.

---

## Completed Refactor Items

### Question Card

Status: Active

Files:

- includes/components/question-card.php
- includes/connectors/question-card-connector.php
- includes/data-sources/question-data-source.php
- assets/css/components/question-card.css

Used by:

- Questions listing template
- BuddyPress profile questions template

---

### Answer Card

Status: Active

Files:

- includes/components/answer-card.php
- includes/connectors/answer-card-connector.php
- includes/data-sources/answer-data-source.php
- assets/css/components/answer-card.css

Used by:

- AnsPress answer template
- BuddyPress profile answers template

---

### Profile Card

Status: Active

Files:

- includes/components/profile-card.php
- includes/connectors/profile-card-connector.php
- includes/data-sources/profile-data-source.php
- assets/css/components/profile-card.css

Used by:

- BuddyPress profile header flow

---

### Meta Row

Status: Active

Files:

- includes/components/meta-row.php
- assets/css/components/meta-row.css

Used inside:

- Question Card
- Answer Card where needed

---

### Pill

Status: Active

Files:

- includes/components/pill.php
- assets/css/components/pill.css

Used for:

- Meta pills
- Taxonomy pills
- Small UI labels

---

### Badge

Status: Active

Files:

- includes/components/badge.php
- assets/css/components/badge.css

Supports:

- Text badges
- Optional image URL badges

---

### Rank

Status: Active

Files:

- includes/components/rank.php
- assets/css/components/rank.css

Supports:

- Text ranks
- Optional image URL ranks

---

## Development Test Shortcode

Temporary shortcode:

[anteenti_component_test]

Purpose:

- Test Badge component
- Test Rank component
- Test optional image support
- Test component CSS loading

Related files:

- includes/connectors/component-test-connector.php
- assets/css/dev/component-test.css

This is temporary and should be removed before production.

---

## Current Expected Console Messages

General pages:

1. AnteEnti Data Sources loaded: Question, Answer, Profile, and AnsPress.
2. AnteEnti Component Loader file executed successfully. Question Card, Answer Card, Profile Card, Meta Row, Pill, Badge, Rank, and connectors are loaded.
3. AnteEnti Component CSS v1 loaded: Question Card, Answer Card, Profile Card, Meta Row, Pill, Badge, and Rank.

Component test page only:

1. AnteEnti Component Test CSS loaded: Badge, Rank, and Dev Test CSS.

---

## Current Safe State

As of Step 70:

- Component loader is active
- Data sources are active
- Question Card is active
- Answer Card is active
- Profile Card is active
- Badge and Rank components are active
- Component CSS files are active
- Component test shortcode is active
- Architecture map file exists
- Architecture status file exists

---

## Next Planned Steps

Recommended next steps:

1. Clean bp-profile.css now that profile-card.css exists
2. Move page-shell-only BuddyPress profile CSS into clearer sections
3. Move taxonomy helper functions out of the main plugin file
4. Start Single Question Page Architecture refactor
5. Start Tag/Category Archive Page Architecture refactor
6. Plan GamiPress connector later

---

## Notes For Future Refactor

### BuddyPress Profile CSS

bp-profile.css should only contain:

- BuddyPress page shell styling
- BuddyPress nav styling
- BuddyPress profile edit page styling
- BuddyPress public profile details styling
- Notifications/settings/profile-photo page styling
- Compatibility fixes for BuddyPress markup

bp-profile.css should not contain Profile Card component styling after profile-card.css is active.

---

### GamiPress

GamiPress should not be added directly into components yet.

Future clean flow should be:

GamiPress
↓
GamiPress Data Source
↓
Profile / Badge / Rank Connector
↓
Badge / Rank / Profile Card Components

---

## Production Cleanup Later

Before production, review and remove:

- Temporary component test shortcode
- Temporary component test CSS
- Temporary console logs
- Any unused old CSS blocks
- Any fallback CSS no longer needed
---

## Step 74 Status — Taxonomy Renderer Bridge Completed

Status: Completed

The taxonomy-related page-shell renderer functions were updated safely.

Updated functions:

- anteenti_tqaui_render_topic_cards()
- anteenti_tqaui_render_left_sidebar()
- anteenti_tqaui_render_right_sidebar()

Important result:

The HTML output was intentionally kept the same so the layout does not change.

Current taxonomy flow:

Home page / sidebar renderer
↓
Taxonomy Data Source
↓
WordPress / AnsPress taxonomy terms

The old taxonomy wrapper functions are still kept for backward compatibility:

- anteenti_tqaui_get_question_category_taxonomy()
- anteenti_tqaui_get_question_tag_taxonomy()

These wrapper functions now point to:

- anteenti_tqaui_taxonomy_data_source_get_question_category_taxonomy()
- anteenti_tqaui_taxonomy_data_source_get_question_tag_taxonomy()

Files involved:

- anteenti-telugu-qa-ui.php
- includes/data-sources/taxonomy-data-source.php

Confirmed after Step 74:

- No duplicate function fatal error
- No 500 error
- Home layout remains normal
- Container width remains normal
- Cards are not squeezed
- Topic cards still show
- Left sidebar categories still show
- Right sidebar tags still show