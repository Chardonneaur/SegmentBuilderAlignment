# SegmentBuilderAlignment

Aligns segment builder dimension categories with the main navigation structure. Moves Location, Events, Conversion, and Acquisition segments under the matching top-level category (Visitors, Actions, Goals, Referrers), consistent with the main menu hierarchy.

> **Warning**
>
> This plugin is experimental and was coded using [Claude Code](https://claude.ai).
> It is provided without any warranty regarding quality, stability, or performance.
> This is a community project and is not officially supported by Matomo.

## Description

In Matomo's segment builder, several dimension categories are fragmented and don't match where they appear in the main navigation:

| Segment builder (before) | Main navigation location | Segment builder (after) |
|---|---|---|
| "Visitor location" | Visitors → Location | **Visitors** |
| "Events" | Actions → Events | **Actions** |
| "Conversion" | Goals | **Goals** |
| "Acquisition" | Referrers | **Referrers** |

This plugin fixes the inconsistency reported in [matomo-org/matomo#23185](https://github.com/matomo-org/matomo/issues/23185) by remapping those categories so the segment builder mirrors the main menu structure.

## Requirements

- Matomo >= 5.0
- PHP >= 8.1

## Installation

### Manual Installation
1. Download the latest release from GitHub
2. Extract to your `matomo/plugins/` directory as `SegmentBuilderAlignment/`
3. Activate the plugin in Administration → Plugins

## License

GPL v3+. See [LICENSE](LICENSE) for details.
