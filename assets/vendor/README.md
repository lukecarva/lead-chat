Vendored third-party libraries (all MIT):

- emoji-mart 5.6.0 (`emoji-mart/browser.js`) - https://github.com/missive/emoji-mart
- @emoji-mart/data 1.2.1 (`emoji-mart-data/native.json` from `sets/15/native.json`, `emoji-mart-data/i18n/pt.json`) - https://github.com/missive/emoji-mart
- emojibase-data 18.0.0 (`pt/compact.json`, see `emoji-mart-data/LICENSE-emojibase`) - https://github.com/milesj/emojibase

`emoji-mart-data/native.json` is the emoji-mart set with Portuguese search keywords
merged in: each emoji's emojibase `pt` label and tags (with and without accents) were
appended to its `keywords`, so searching "avião" or "aviao" finds ✈️.

Used only in the admin settings page (emoji picker). The data file is loaded on
demand when a picker is first opened.
