# Zenless Zone Zero Character Profiles — Version 3.4

This folder contains one JSON file per playable Agent, covering the released roster through Version 3.4
(The Finality of the Day), as of 2026-12-08.

Roster count: 64 Agents.

Notes:
- Soldier 0 - Anby and Starlight - Billy Kid are separate playable Agent entries.
- Orphie Magnusson & Magus and Sunbringer are each represented as one Agent entry.
- Kafka is NOT included: although announced for Version 3.4, her Signal Search starts on 2027-01-01,
  after the as-of date used for this dataset.
- `height` values are populated from the supplied Agent height list; entries without an official measurement retain a note or "Unknown".
- `traits` remain empty arrays; voice lines are not used.
- `image` and `icon` store local asset paths; optional `image_variants` arrays hold labeled alternate portraits for forms or skins, with optional per-variant `height` values.
- Emoticon images are automatically matched to profiles from `assets/Character Emoticons/`, including root-level images, version folders ending in `Character Avatars`, and sticker folders. Characters without matching assets show an empty-state message. Wise, Belle, and Kafka are intentionally excluded.
- `color` is a suggested UI accent palette based on the Agent's Attribute, not an official character color.
- `bio` is a short generated roster summary, not an official in-game biography.
- `class` stores the in-game Specialty (Attack, Anomaly, Stun, Support, Defense, Rupture, Armorer).
- Element icons are read from `assets/BadgesAndElements/`; the roster filter keeps Lumiflux separate and groups Frost under Ice, Honed Edge under Physical, Auric Ink under Ether, and Genesis Flare under Fire.
- `voidhunter` is true for the playable Agents explicitly identified as Void Hunters in the researched roster:
  Hoshimi Miyabi, Ye Shunguang, Remielle Dan, and Sunbringer.

Primary roster references:
- HoYoverse Version 3.4 update announcement:
  https://zenless.hoyoverse.com/en-us/news/167559
- HoYoverse Version 3.4 content preview:
  https://zenless.hoyoverse.com/en-us/news/167562
- Version 3.4 roster/release-order reference (updated 2026-12-05):
  https://timesaver.gg/blog/zzz-characters-list
