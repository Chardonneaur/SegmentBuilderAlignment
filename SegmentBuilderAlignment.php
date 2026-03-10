<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\SegmentBuilderAlignment;

use Piwik\Plugin;
use Piwik\Segment\SegmentsList;

/**
 * Aligns segment builder dimension categories with the main navigation structure.
 *
 * Several segment categories in the builder are fragmented (e.g. "Location",
 * "Events", "Conversion", "Acquisition") while in the main navigation they
 * appear as subcategories of Visitors, Actions, Goals, or Referrers.
 * This plugin remaps them to match the nav hierarchy.
 *
 * See: https://github.com/matomo-org/matomo/issues/23185
 */
class SegmentBuilderAlignment extends Plugin
{
    /**
     * Category remappings: segment builder category → navigation top-level category.
     *
     * UserCountry_VisitLocation  "Visitor location"  → Visitors (Location is a sub of Visitors in nav)
     * Events_Events              "Events"            → Actions  (Events is a sub of Actions in nav)
     * Goals_Conversion           "Conversion"        → Goals    (GoalName, Revenue, IdGoal, etc.)
     * Acquisition                "Acquisition"       → Referrers (channel / channel grouping dims)
     */
    private const CATEGORY_MAP = [
        'UserCountry_VisitLocation' => 'General_Visitors',
        'Events_Events'             => 'General_Actions',
        'Goals_Conversion'          => 'Goals_Goals',
        'Acquisition'               => 'Referrers_Referrers',
    ];

    public function registerEvents()
    {
        return [
            'Segment.filterSegments' => 'alignCategories',
        ];
    }

    public function alignCategories(SegmentsList &$list)
    {
        foreach ($list->getSegments() as $segment) {
            $current = $segment->getCategoryId();
            if (isset(self::CATEGORY_MAP[$current])) {
                $segment->setCategory(self::CATEGORY_MAP[$current]);
            }
        }
    }
}
