# Fondstart · Petal export review

**Jacob Cassidy accepted the final review on December 26, 2026. No exceptions.**

Jacob Cassidy approved [handoff r1](assets/handoff/design-handoff.md) at `d3d03ab309bcab9a593814817884eca325e9f283` with no exceptions. The [manifest](assets/handoff/design-manifest.json) records all four Sketch frame IDs and the [checksums](assets/handoff/SHA256SUMS) cover the master, guide, artwork, previews, approval record and manifest.

Jacob accepted the review at `10bc2ac882bc9cbd132d9390d3d06558bf92b9d2` and requested archiving. The manifest SHA-256 at acceptance was `d63ea3ef7ea2b55a255a66ea1169c04af23123de173e12218034b8e36564548e`.

Archiving updated the guide and handoff links, their checksums and the manifest. The initial archive manifest SHA-256 was `86e893f087e57dc039ad3fd61b2025f2dc1aa41c0d6e195338fb93e73013537e`. Formatting the approval line as plain text for Markdown lint changed the handoff checksum. The current manifest SHA-256 is `a7b8beef4c465b3f933e8000b58a4a5d9a3bcf03c63262e25602373686305276`. The Sketch master, all eight exports and all preview images are unchanged.

## Results

The Conduxary offline verifier passed. The standalone artwork and previews are byte-for-byte identical to the approved revision. The guide retains the approved usage rules. The handoff notes now record the approval. No dependent product or WordPress template changed.

On macOS 26.7.3, librsvg 2.63.5 rendered the SVGs and ImageMagick resized the transparent PNGs independently. All 32 renders at 16, 24, 32 and 64 px matched the [approved size sheet](assets/handoff/sizes.png) pixel for pixel. The four larger previews also matched. Both appearances preserve the right-angle opening between the stem and petal, the exact spelling, the letter spacing and the open counters of o, d and a. Keep the wordmark at 24 px or larger so r and t stay distinct.

### Placement measurements

Measured from visible edges in the [placement preview](assets/handoff/placements.png) at native resolution. Clearances are conservative lower bounds in pixels, in left, top, right and bottom order.

| Files in assets/images/logos | Background | Height | Required per side | Verified clear space |
| --- | --- | --- | --- | --- |
| fondstart-symbol-positive, SVG and PNG | White | 16 px | 4 px | 16, 18, 12, 19 |
| fondstart-symbol-reversed, SVG and PNG | Black | 16 px | 4 px | 16, 18, 12, 19 |
| fondstart-wordmark-positive, SVG and PNG | White | 24 px | 6 px | 18, 15, 26, 14 |
| fondstart-wordmark-reversed, SVG and PNG | Black | 24 px | 6 px | 18, 15, 26, 14 |

Each SVG has one title, “Fondstart”, and filled vector paths without font dependencies. The [guide](../../../../docs/business/identity/fondstart.md) requires one accessible name and an empty alt attribute for a repeated decorative mark. Runtime accessibility and integration are outside this standalone delivery.

The artwork is original work for CassidyDC’s Fondstart project. The [source record](../../../../docs/product/research/fondstart-logo.md) and [concept decision](fondstart-logo.md) document its origin and scope. No third-party lettering or reference images ship in the marks. No discrepancies or corrections were needed during final review.
