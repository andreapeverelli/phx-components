<?php

/*
 * Copyright (c) 2026 Andrea Peverelli
 * https://github.com/andreapeverelli/phx-components.git
 *
 * SPDX-License-Identifier: GPL-3.0-only
 */

declare(strict_types=1);

namespace AndreaPeverelli\PhxComponents;

use AndreaPeverelli\Phx\App;
use AndreaPeverelli\Phx\Color;
use AndreaPeverelli\Phx\Typo;
use AndreaPeverelli\Phx\Icon;
use AndreaPeverelli\Phx\IconVariant;

final class FilledButton {
    private function __construct() {}

    public static function render(
        App $app,
        string $label,
        string $size,
        string $on_click,
        ?IconVariant $icon = null,
        string $type = "button",
    ): void
    {
        /*
         * DEPENDENCIES
         */

        // PALETTE

        $primary__background = $app->color(new Color(
            role: "primary",
            mode: "background-color",
        ));
        $on_primary__color = $app->color(new Color(
            role: "on-primary",
            mode: "color",
        ));
        $primary__on_primary__008__background = $app->color(new Color(
            role: "state--primary--on-primary--0.08",
            mode: "background-color",
        ));
        $primary__on_primary__01__background = $app->color(new Color(
            role: "state--primary--on-primary--0.1",
            mode: "background-color",
        ));
        $outline = $app->color(new Color(role: "outline", mode: "outline"));

        // TYPESCALE

        if(
            $size === "xsmall" ||
            $size === "small"
        ) {
            $label_large = $app->typo(new Typo(
                role: "label",
                sub_role: "large",
            ));
        } else if($size === "medium") {
            $title_medium = $app->typo(new Typo(
                role: "title",
                sub_role: "medium",
            ));
        } else if($size === "large") {
            $headline_small = $app->typo(new Typo(
                role: "headline",
                sub_role: "small",
            ));
        } else if ($size === "xlarge") {
            $headline_large = $app->typo(new Typo(
                role: "headline",
                sub_role: "large",
            ));
        }

        // MOTION

        $expressive_fast_effects = $app->motion("expressive-fast-effects");

        /*
         * COMPONENT PARTS
         */

        // LEADING ICON
        // ============

        $leading_icon = "";

        if($icon) {
            if(
                $size === "xsmall" ||
                $size === "small"
            ) {
                $leading_icon_size = 20;
            } else if ($size === "medium") {
                $leading_icon_size = 24;
            } else if ($size === "large") {
                $leading_icon_size = 32;
            } else if ($size === "xlarge") {
                $leading_icon_size = 40;
            }

            if(
                $size === "xsmall" ||
                $size === "small" ||
                $size === "medium"
            ) {
                $leading_icon_weight = 500;
            } else if (
                $size === "large" ||
                $size === "xlarge"
            ) {
                $leading_icon_weight = 400;
            }

            $leading_icon_class = $app->icon(new Icon(
                variant: $icon,
                size: $leading_icon_size,
                weight: $leading_icon_weight,
            ));
            $leading_icon_value = $icon->value;

            $leading_icon_color = $on_primary__color;

            // HTML

            $leading_icon = <<<HTML
            <div
                class="
                    leading-icon
                    $leading_icon_class
                    $leading_icon_color
                "
            >$leading_icon_value</div>
            HTML;
        }

        // LABEL TEXT
        // ==========

        if(
            $size === "xsmall" ||
            $size === "small"
        ) {
            $label_text_typo = $label_large;
        } else if($size === "medium") {
            $label_text_typo = $title_medium;
        } else if($size === "large") {
            $label_text_typo = $headline_small;
        } else if($size === "xlarge") {
            $label_text_typo = $headline_large;
        }

        $label_text_color = $on_primary__color;

        // HTML

        $label_text = <<<HTML
        <span
            class="
                label-text
                $label_text_color
            "
        >$label</span>
        HTML;

        // BUTTON
        // ======

        $button_id = uniqid();

        if($size === "xsmall") {
            $button_height = "32px";
        } else if($size === "small") {
            $button_height = "40px";
        } else if($size === "medium") {
            $button_height = "56px";
        } else if($size === "large") {
            $button_height = "96px";
        } else if($size === "xlarge") {
            $button_height = "136px";
        }

        if($size === "xsmall") {
            $button_padding = "12px";
        } else if($size === "small") {
            $button_padding = "16px";
        } else if($size === "medium") {
            $button_padding = "24px";
        } else if($size === "large") {
            $button_padding = "48px";
        } else if($size === "xlarge") {
            $button_padding = "64px";
        }

        if($size === "xsmall") {
            $button_gap = "4px";
        } else if(
            $size === "small" ||
            $size === "medium"
        ) {
            $button_gap = "8px";
        } else if($size === "large") {
            $button_gap = "12px";
        } else if($size === "xlarge") {
            $button_gap = "16px";
        }

        if($app->getShape() === "round") {
            $button_radius =
                ((string) ((int) str_replace("px", "", $button_height)) / 2) . "px";
        } else if($app->getShape() === "square") {
            if(
                $size === "xsmall" ||
                $size === "small"
            ) {
                $button_radius = "12px";
            } else if($size === "medium") {
                $button_radius = "16px";
            } else if(
                $size === "large" ||
                $size === "xlarge"
            ) {
                $button_radius = "28px";
            }
        }

        if(
            $size === "xsmall" ||
            $size === "small"
        ) {
            $button_pressed_radius = "8px";
        } else if($size === "medium") {
            $button_pressed_radius = "12px";
        } else if(
            $size === "large" ||
            $size === "xlarge"
        ) {
            $button_pressed_radius = "16px";
        }

        if(
            $size === "xsmall" ||
            $size === "small" ||
            $size === "medium"
        ) {
            $button_outline_width = "1px";
        } else if($size === "large") {
            $button_outline_width = "2px";
        } else if($size === "xlarge") {
            $button_outline_width = "3px";
        }

        $button_enabled_background = $primary__background;
        $button_hovered_background = $primary__on_primary__008__background;
        $button_focused_background = $primary__on_primary__01__background;
        $button_pressed_background = $button_focused_background;

        $button_focused_outline = $outline;
        $button_pressed_outline = $button_focused_outline;

        // HTML

        $button = <<<HTML
        <button
            id="$button_id"
            class="
                button
                enabled
                $button_enabled_background
            "
            type="$type"
        >
            $leading_icon
            $label_text
        </button>
        HTML;

        // CSS

        $button_css = <<<CSS
        div.filled-button > button.button {
            display: flex;
            flex: 1;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            min-width: 0;
            height: $button_height;
            padding-left: $button_padding;
            padding-right: $button_padding;
            gap: $button_gap;
            border-radius: $button_radius;
            border: none;
        }

        div.filled-button > button.button.pressed {
            border-radius: $button_pressed_radius;
        }

        div.filled-button > :is(button.button.focused, button.button.pressed) {
            outline-style: solid;
            outline-width: $button_outline_width;
        }
        CSS;

        // JS

        $button_instance_js = <<<JS
        const |button| = document.getElementById("$button_id");
        JS;

        $button_shared_js = <<<JS
        const |button_states| = {
            reset: {0: "button"},

            enabled: {background: "$button_enabled_background"},
            hovered: {background: "$button_hovered_background"},
            focused: {
                background: "$button_focused_background",
                outline: "$button_focused_outline",
            },
            pressed: {
                background: "$button_pressed_background",
                outline: "$button_pressed_outline",
            },
        };
        JS;

        // TOUCH AREA
        // ==========

        $touch_area_id = uniqid();

        // HTML

        $touch_area = <<<HTML
        <div
            id="$touch_area_id"
            class="
                filled-button
                touch-area
            "
        >$button</div>
        HTML;

        // CSS

        $touch_area_css = <<<CSS
        div.touch-area {
            display: flex;
            flex: 1;
            justify-content: center;
            align-items: center;
            min-width: 0;
            max-width: 256px;
            min-height: 48px;
        }
        CSS;

        // JS

        $touch_area_instance_js = <<<JS
        const |touch_area| = document.getElementById("$touch_area_id");
        JS;

        $touch_area_shared_js = <<<JS
        |touch_area|.addEventListener("mouseenter", function(event) {
            event.preventDefault();

            phxSetState({
                element: |button|,
                states: |button_states|,
                from: "enabled",
                to: "hovered",
            });
        });

        |touch_area|.addEventListener("mouseleave", function(event) {
            event.preventDefault();

            phxSetState({
                element: |button|,
                states: |button_states|,
                from: "hovered",
                to: "enabled",
            });
        });

        |touch_area|.addEventListener("focusin", function(event) {
            event.preventDefault();

            phxSetState({
                element: |button|,
                states: |button_states|,
                from: "enabled",
                to: "focused",
            });
        });

        |touch_area|.addEventListener("focusout", function(event) {
            event.preventDefault();

            phxSetState({
                element: |button|,
                states: |button_states|,
                from: "focused",
                to: "enabled",
            });
        });

        |touch_area|.addEventListener("click", function(event) {
            event.preventDefault();

            phxSetState({
                element: |button|,
                states: |button_states|,
                from: "enabled",
                to: "pressed",
            });

            $on_click();
        });
        JS;

        /*
         * COMPONENT REGISTRATION
         */

        // HTML

        $app->component->html = $touch_area;

        // CSS

        array_push($app->component->css,
            $button_css,
            $touch_area_css,
        );

        // JS

        array_push($app->component->js_after, <<<JS
        function phx_filled_button_init(
            |button|,
            |touch_area|,
        ) {
            $button_shared_js
            $touch_area_shared_js
        }
        JS,

        <<<JS
        $button_instance_js
        $touch_area_instance_js

        phx_filled_button_init(
            |button|,
            |touch_area|,
        );
        JS);
    }
}

// the outline offset
