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

final class FilledInput
{
    private function __construct() {}

    public static function render(
        App $app,
        string $name,
        string $type,
        string $placeholder,
        ?string $supporting_text = null,
        ?IconVariant $icon = null,
        string $value = "",
        ?float $min = null,
        ?float $max = null,
        ?float $step = null,
        bool $required = false,
    ): void
    {
        /*
         * DEPENDENCIES
         */

        // PALETTE

        $on_surface_variant__color = $app->color(new Color(
            role: "on-surface-variant",
            mode: "color",
        ));
        $primary__color = $app->color(new Color(
            role: "primary",
            mode: "color",
        ));
        $surface_container_highest__background = $app->color(new Color(
            role: "surface-container-highest",
            mode: "background-color",
        ));
        $on_surface__color = $app->color(new Color(
            role: "on-surface",
            mode: "color",
        ));
        $surface_container_highest__on_surface__008__background =
            $app->color(new Color(
                role: "state--surface-container-highest--on-surface--0.08",
                mode: "background-color",
            ));
        $primary__caret_color = $app->color(new Color(
            role: "primary",
            mode: "caret-color",
        ));
        $on_surface_variant__box_shadow__1px = $app->color(new Color(
            role: "on-surface-variant",
            mode: "box-shadow",
            box_shadow_mode: "inset",
            box_shadow_offset_y: "-1px",
        ));
        $primary__box_shadow__3px = $app->color(new Color(
            role: "primary",
            mode: "box-shadow",
            box_shadow_mode: "inset",
            box_shadow_offset_y: "-3px",
        ));

        // TYPESCALE

        $body_large = $app->typo(new Typo(role: "body", sub_role: "large"));
        $body_small = $app->typo(new Typo(role: "body", sub_role: "small"));

        // MOTION

        $expressive_fast_effects = $app->motion("expressive-fast-effects");
        $expressive_fast_spatial = $app->motion("expressive-fast-spatial");

        /*
         * COMPONENT PARTS
         */

        // LEADING ICON
        // ============

        if($icon) {
            $leading_icon_class = $app->icon(new Icon(
                variant: $icon,
                size: 24,
                weight: 400,
            ));

            $leading_icon_enabled_color = $on_surface_variant__color;

            //HTML

            $leading_icon = <<<HTML
            <div
                class="
                    leading-icon
                    $leading_icon_enabled_color
                    $leading_icon_class
                "
            >{$icon->value}</div>
            HTML;
        } else $leading_icon = "";

        // TRAILING ICON
        // =============

        $trailing_icon_id = uniqid();
        $trailing_icon_variant = $type !== "password" ?
            IconVariant::CANCEL
            : IconVariant::VISIBILITY;
        $trailing_icon_value = $trailing_icon_variant->value;
        $trailing_icon_default = $app->icon(new Icon(
            variant: $trailing_icon_variant,
            size: 24,
            weight: 400,
        ));
        $trailing_icon_variant = "";
        if($type === "password")
            $trailing_icon_variant = $app->icon(new Icon(
                variant: IconVariant::VISIBILITY_OFF,
                size: 24,
                weight: 400,
            ));
        $trailing_icon_action = $type === "password" ? "visibility" : "cancel";

        $trailing_icon_enabled_color = $on_surface_variant__color;
        $trailing_icon_hovered_color = $primary__color;

        // HTML

        $trailing_icon = <<<HTML
        <div
            id="$trailing_icon_id"
            class="
                trailing-icon
                enabled
                $trailing_icon_enabled_color
                $trailing_icon_default
            "
        >$trailing_icon_value</div>
        HTML;

        // CSS

        $trailing_icon_css = <<<CSS
        div.phx-filled-input >
        div.content-container >
        button.trailing-icon-container >
        :is(div.leading-icon, div.trailing-icon) {
            font-size: 24px;
        }

        div.phx-filled-input >
        div.content-container >
        button.trailing-icon-container >
        div.trailing-icon {
            display: none;
        }

        div.phx-filled-input >
        div.content-container.focused >
        button.trailing-icon-container >
        div.trailing-icon {
            display: block;
        }
        CSS;

        // JS

        $trailing_icon_instance_js = <<<JS
        const |trailing_icon| = document.getElementById("$trailing_icon_id");
        const |trailing_icon_action| = "$trailing_icon_action";
        let |trailing_icon_switch| = {value: false};
        const |trailing_icon_default| = "$trailing_icon_default";
        JS;

        $trailing_icon_shared_js = <<<JS
        const |trailing_icon_states| = {
            reset: {0: "trailing-icon"},

            enabled: {color: "$trailing_icon_enabled_color"},
            hovered: {color: "$trailing_icon_hovered_color"},

            "default-icon": {icon: |trailing_icon_default|},
            "variant-icon": {icon: "$trailing_icon_variant"},
        };
        JS;

        // INPUT
        // =====
        $input_id = uniqid();

        $input_enabled_background = $surface_container_highest__background;
        $input_enabled_color = $on_surface__color;
        $input_enabled_caret_color = $primary__caret_color;
        $input_enabled_typo = $body_large;

        $input_hovered_background =
            $surface_container_highest__on_surface__008__background;

        $input_min = $min ? "min=\"$min\"" : "";
        $input_max = $max ? "max=\"$max\"" : "";
        $input_step = $step ? "step=\"$step\"" : "";
        $input_required = $required ? "required=\"true\"" : "";

        // HTML

        $input = <<<HTML
        <input
            id="$input_id"
            name="$name"
            class="
                input
                $input_enabled_background
                $input_enabled_color
                $input_enabled_caret_color
                $input_enabled_typo
            "
            type="$type"
            placeholder="$placeholder"
            value="$value"
            $input_min
            $input_max
            $input_step
            $input_required
        />
        HTML;

        // CSS

        $input_css = <<<CSS
        div.phx-filled-input >
        div.content-container >
        div.input-container >
        input.input {
            display: flex;
            border: none;
            padding: 0;
            margin: 0;
            min-width: 0;
            width: 100%;
            height: 0;
        }

        div.phx-filled-input >
        div.content-container >
        div.input-container >
        input.input:focus-visible {
            outline: none;
        }

        div.phx-filled-input >
        div.content-container.focused >
        div.input-container >
        input.input {
            height: auto;
        }
        CSS;

        // JS

        $input_instance_js = <<<JS
        const |input| = document.getElementById("$input_id");
        JS;

        $input_shared_js = <<<JS
        const |input_states| = {
            reset: {
                0: "input",
                1: "$input_enabled_color",
                2: "$input_enabled_caret_color",
                3: "$input_enabled_typo",
            },

            enabled: {background: "$input_enabled_background"},
            hovered: {background: "$input_hovered_background"},
        };
        JS;

        // LABEL TEXT
        // ==========

        $label_text_id = uniqid();

        $label_text_enabled_color = $on_surface_variant__color;
        $label_text_enabled_typo = $body_large;

        $label_text_focused_color = $primary__color;
        $label_text_focused_typo = $body_small;

        // HTML

        $label_text = <<<HTML
        <label
            id="$label_text_id"
            class="
                label-text
                $label_text_enabled_color
                $label_text_enabled_typo
            "
            for="$input_id"
        >$placeholder</label>
        HTML;

        // CSS

        $label_text_css = <<<CSS
        div.main-container >
        div.content-container >
        div.input-container >
        label.label-text {
            padding: 0;
            margin: 0;
        }
        CSS;

        // JS

        $label_text_instance_js = <<<JS
        const |label_text| = document.getElementById("$label_text_id");
        JS;

        $label_text_shared_js = <<<JS
        const |label_text_states| = {
            reset: {
                0: "label-text",
                1: "$label_text_enabled_typo",
            },

            enabled: {
                color: "$label_text_enabled_color",
                typo: "$label_text_enabled_typo",
            },
            focused: {
                color: "$label_text_focused_color",
                typo: "$label_text_focused_typo",
            },
        };
        JS;

        // INPUT CONTAINER
        // ===============

        // HTML

        $input_container = <<<HTML
        <div class="input-container">
            $label_text
            $input
        </div>
        HTML;

        // CSS

        $input_container_css = <<<CSS
        div.phx-filled-input > div.content-container > div.input-container {
            display: flex;
            flex: 1;
            min-width: 0;
            flex-direction: column;
            align-items: flex-start;
        }
        CSS;

        // TRAILING ICON CONTAINER
        // =======================

        $trailing_icon_container_id = uniqid();

        // HTML

        $trailing_icon_container = <<<HTML
        <button
            id="$trailing_icon_container_id"
            class="trailing-icon-container"
            type="button"
        >$trailing_icon</button>
        HTML;

        // CSS

        $trailing_icon_container_css = <<<CSS
        div.phx-filled-input >
        div.content-container >
        button.trailing-icon-container {
            display: flex;
            height: 0;
            width: 48px;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            background: none;
            border: none;
            padding: 0;
            margin: 0;
        }

        div.phx-filled-input >
        div.content-container.focus >
        button.trailing-icon-container {
            height: 48px;
        }
        CSS;

        // JS

        $trailing_icon_container_instance_js = <<<JS
        const |trailing_icon_container| =
            document.getElementById("$trailing_icon_container_id");
        JS;

        $trailing_icon_container_shared_js = <<<JS
        |trailing_icon_container|.addEventListener("click", function (event) {
            event.preventDefault();

            if(|trailing_icon_action| === "cancel") {
                |input|.value = "";
            } else if(|trailing_icon_action| === "visibility") {
                |trailing_icon_switch|.value = !|trailing_icon_switch|.value;
                |input|.type = |trailing_icon_switch|.value ? "text" : "password";

                phxSetState({
                    element: |trailing_icon|,
                    states: |trailing_icon_states|,
                    from: "enabled",
                    to: "focus-hover",
                    extra: [
                        |trailing_icon_switch|.value ?
                            "variant-icon"
                            : "default-icon"
                    ],
                });

                |trailing_icon|.textContent = |trailing_icon_switch|.value ?
                    "visibility_off"
                    : "visibility";
            }

            |input|.focus();
        });

        |trailing_icon_container|.addEventListener("mouseenter", function(event) {
            event.preventDefault();

            phxSetState({
                element: |trailing_icon|,
                states: |trailing_icon_states|,
                from: "enabled",
                to: "hovered",
                extra: |trailing_icon_action| === "visibility" ?
                    |trailing_icon_switch|.value ?
                        ["variant-icon"]
                        : ["default-icon"]
                    : ["default-icon"],
            });
        });

        |trailing_icon_container|.addEventListener("mouseleave", function(event) {
            event.preventDefault();

            phxSetState({
                element: |trailing_icon|,
                states: |trailing_icon_states|,
                from: "hovered",
                to: "enabled",
                extra: |trailing_icon_action| === "visibility" ?
                    |trailing_icon_switch|.value ?
                        ["variant-icon"]
                        : ["default-icon"]
                    : ["default-icon"],
            });
        });
        JS;

        // CONTENT CONTAINER
        // =================

        $content_container_id = uniqid();
        $content_container_padding_left = $icon ? "12px" : "16px";

        $content_container_enabled_background =
            $surface_container_highest__background;
        $content_container_enabled_shadow =
            $on_surface_variant__box_shadow__1px;

        $content_container_focused_background =
            $content_container_enabled_background;
        $content_container_focused_shadow = $primary__box_shadow__3px;

        $content_container_hovered_background =
            $surface_container_highest__on_surface__008__background;
        $content_container_hovered_shadow =
            $content_container_focused_shadow;

        // HTML

        $content_container = <<<HTML
        <div
            id="$content_container_id"
            class="
                content-container
                enabled
                $content_container_enabled_background
                $content_container_enabled_shadow
            "
        >
            $leading_icon
            $input_container
            $trailing_icon_container
        </div>
        HTML;

        // CSS

        $content_container_css = <<<CSS
        div.phx-filled-input > div.content-container {
            display: flex;
            flex: 1;
            flex-direction: row;
            align-items: center;
            justify-content: flex-start;
            text-align: left;
            padding-left: $content_container_padding_left;
            padding-right: 16px;
            gap: 16px;
            min-height: 56px;
            border-radius: 4px 4px 0 0;
            box-sizing: border-box;
            width: 100%;
        }
        CSS;

        // JS

        $content_container_instance_js = <<<JS
        const |content_container| =
            document.getElementById("$content_container_id");
        JS;

        $content_container_shared_js = <<<JS
        const |content_container_states| = {
            reset: {0: "content-container"},

            enabled: {
                background: "$content_container_enabled_background",
                shadow: "$content_container_enabled_shadow",
            },
            hovered: {
                background: "$content_container_hovered_background",
                shadow: "$content_container_hovered_shadow",
            },
            focused: {
                background: "$content_container_focused_background",
                shadow: "$content_container_focused_shadow",
            },
        };

        |content_container|.addEventListener("click", function (event) {
            event.preventDefault();

            phxSetState({
                element: |content_container|,
                states: |content_container_states|,
                from: "enabled",
                to: "focused",
            });

            phxSetState({
                element: |label_text|,
                states: |label_text_states|,
                from: "enabled",
                to: "focused",
            });

            if(!|trailing_icon_container|.contains(document.activeElement))
                |input|.focus();
        });
        
        |content_container|.addEventListener("mouseenter", function (event) {
            event.preventDefault();

            phxSetState({
                element: |content_container|,
                states: |content_container_states|,
                from: "enabled",
                to: "hovered",
            });

            phxSetState({
                element: |input|,
                states: |input_states|,
                from: "enabled",
                to: "hovered",
            });
        });

        |content_container|.addEventListener("mouseleave", function (event) {
            event.preventDefault();

            phxSetState({
                element: |content_container|,
                states: |content_container_states|,
                from: "hovered",
                to: "enabled",
            });

            phxSetState({
                element: |input|,
                states: |input_states|,
                from: "hovered",
                to: "enabled",
            });
        });

        |content_container|.addEventListener("focusout", function (event) {
            event.preventDefault();

            if(|input|.value === "") {
                phxSetState({
                    element: |content_container|,
                    states: |content_container_states|,
                    from: "focused",
                    to: "enabled",
                });

                phxSetState({
                    element: |input|,
                    states: |input_states|,
                    from: "focused",
                    to: "enabled",
                });

                phxSetState({
                    element: |label_text|,
                    states: |label_text_states|,
                    from: "focused",
                    to: "enabled",
                });
            }
        });
        JS;

        // SUPPORTING TEXT
        // ===============

        // HTML

        $supporting_text = $supporting_text ? <<<HTML
        <div class="supporting-text">$supporting_text</div>
        HTML : "";

        // MAIN CONTAINER
        // ==============

        $main_container_id = uniqid();

        // HTML

        $main_container = <<<HTML
        <div
            id="$main_container_id"
            class="
                phx-filled-input
                main-container
            "
        >
            $content_container
            $supporting_text
        </div>
        HTML;

        // CSS

        $main_container_css = <<<CSS
        div.phx-filled-input, div.phx-filled-input * {
            transition:
                all $expressive_fast_effects,
                font-size $expressive_fast_spatial;
        }

        div.phx-filled-input {
            display: flex;
            flex-direction: column;
            max-width: 256px;
        }
        CSS;

        // JS

        $main_container_instance_js = <<<JS
        const |main_container| = document.getElementById("$main_container_id");
        JS;

        $main_container_shared_js = <<<JS
        |main_container|.addEventListener("focusin", function (event) {
            event.preventDefault();

            phxSetState({
                element: |content_container|,
                states: |content_container_states|,
                from: "enabled",
                to: "focused",
            });

            phxSetState({
                element: |label_text|,
                states: |label_text_states|,
                from: "enabled",
                to: "focused",
            });

            if(!|trailing_icon_container|.contains(document.activeElement))
                |input|.focus();
        });
        JS;

        /*
         * COMPONENT REGISTRATION
         */
        
        // HTML

        $app->component->html = $main_container;

        // CSS

        array_push($app->component->css,
            $trailing_icon_css,
            $trailing_icon_container_css,
            $input_css,
            $label_text_css,
            $input_container_css,
            $content_container_css,
            $main_container_css,
        );

        // JS

        array_push($app->component->js_after, <<<JS
        function phx_filled_input_init(
            |trailing_icon|,
            |trailing_icon_action|,
            |trailing_icon_switch|,
            |trailing_icon_default|,
            |trailing_icon_container|,
            |input|,
            |label_text|,
            |content_container|,
            |main_container|,
        ) {
            $trailing_icon_shared_js
            $trailing_icon_container_shared_js
            $input_shared_js
            $label_text_shared_js
            $content_container_shared_js
            $main_container_shared_js
            
            document.addEventListener("click", function (event) {
                event.preventDefault();

                if(!|content_container|.contains(event.target)) |input|.blur();
            });
         }
        JS,

        <<<JS
        $trailing_icon_instance_js
        $trailing_icon_container_instance_js
        $label_text_instance_js
        $input_instance_js
        $content_container_instance_js
        $main_container_instance_js

        phx_filled_input_init(
            |trailing_icon|,
            |trailing_icon_action|,
            |trailing_icon_switch|,
            |trailing_icon_default|,
            |trailing_icon_container|,
            |input|,
            |label_text|,
            |content_container|,
            |main_container|,
        );
        JS);
    }
}
