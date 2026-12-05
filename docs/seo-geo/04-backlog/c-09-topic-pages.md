# C-09 / C-10 · Machine and fault pages

Started 2026-12-05 · Status: **sample (Fans, EN + PL) ready for review; remaining topics proposed below**

## What a topic page is

A page that answers what people search for, by machine or by fault (e.g. "fan vibration monitoring", "exhaust fan bearing"). Each page has:

Built only from the designed blocks the Sonora page uses (redesigned 2026-12-05 after the first draft looked off):

1. Header with the topic photo from Sonora's "Monitored equipment" set, the H1, a subtitle and a "Build my setup" button.
2. "Why monitor …": short intro next to a real photo from one of the case studies.
3. The faults as cards.
4. "How Sonora monitors …": installation and how it works, next to Sonora's sensor and gateway photo, with a "Build my setup" button.
5. "Validated defects in the dashboard", next to the dashboard screenshot.
6. The matching case studies, as cards.
7. 2–3 questions with answers (FAQ, also sent to search engines as FAQ data).

Photos for the other topics exist in the same set: factory-motors, factory-gearboxes, factory-compressors, factory-pumps, factory-bearings.

Nothing existing changes: case studies, their URLs and other pages stay as they are. The pages are created as drafts by the seed `seo-topic-pages` and published after review.

## Sample: Fans (6 case studies)

- EN: `/fan-vibration-monitoring/`, "Vibration monitoring for industrial fans"
- PL: `/pl/monitoring-drgan-wentylatorow/`, "Monitoring drgań wentylatorów przemysłowych"
- Case studies: fan-bearing-wear, fan-imbalance, fan-fault, exhaust-fan-motor-bearing-fault, dryer-fan-motor-fault, blower-bearing-wear.
- Targets searches already seen in Search Console: "exhaust fan bearing", "fan fault", "exhaust fan motor bearings", "fan damage", "zużyte łożyska silnika wentylatora".

## Proposed topics (to build after the sample is approved)

Only groups with enough real cases (at least 2–3), so no page is thin.

| Topic | EN slug (proposal) | Case studies |
|---|---|---|
| Fans *(sample)* | fan-vibration-monitoring | 6 (listed above) |
| Woodworking cutters, spindles and saws | cutter-spindle-vibration-monitoring | cutter-bearing-wear, cutter-wear-on-edge-processing-line, diamond-cutter-fault, diamond-cutter-motor-bearing-fault, bearing-deterioration-detected-on-an-ima-motor, bearing-deterioration-on-a-cutting-motor, tool-holder-looseness, scoring-saw-blade-wear |
| Electric motors | electric-motor-vibration-monitoring | motor-defect, motor-bearing-wear-detected-on-uv-processing-line, bearing-fault, granulator-bearing-fault-validated-after-initial-dismissal, disc-mill-bearing-wear, sanding-line-shaft-wear |
| Compressors and vacuum pumps | compressor-vibration-monitoring | becker-compressor-vane-wear, kekava-ammonia-compressor-fault, compressor-motor-bearing-wear |
| Pumps | pump-vibration-monitoring | pump-failure, circulation-pump-bearing-failure |
| Belt drives, gearboxes and shredders | gearbox-belt-drive-vibration-monitoring | belt-imbalance-on-grinding-machine, belt-misalignment-detected-on-main-motor, gearbox-fault-detected-on-a-conveyor-drive, shredder-failure, shredder-engine-fault |
| **Fault:** bearing wear | bearing-wear-detection | about 15 cases with bearing faults |
| **Fault:** imbalance and misalignment | imbalance-misalignment-detection | fan-imbalance, belt-imbalance-on-grinding-machine, diamond-cutter-fault, pump-failure, belt-misalignment-detected-on-main-motor |

Each in English and Polish: about 16 pages.

## Open points before publishing

1. **Card texts name clients.** The cards show each case study's excerpt, e.g. "Learn how Sonora detected fan bearing wear at Ulmas…". On new pages that promotes client names, which Viezo wants to avoid. Proposal: replace the excerpts with the approved Google descriptions (no client names). This also changes the cards on the Sonora page and /case-studies/. Waiting for Viezo's answer (asked 2026-10-29).
2. **Links to the new pages.** Pages nobody links to are ignored by Google. After publishing: a link from the Sonora page ("Monitored equipment" section), from each matching case study, and a small hub page listing all topics.
3. Polish texts are checked by Viezo's reviewer.
