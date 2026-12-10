export default function installVueJqueryCompat($, Vue) {
    if (!$ || !Vue) {
        console.warn("Vue/jQuery compatibility layer not loaded.");
        return;
    }

    const originalShow = $.fn.show;
    const originalHide = $.fn.hide;

    $.fn.show = function () {
        this.each(function () {
            $(this).attr("data-jquery-display-state", "visible");
        });

        return originalShow.apply(this, arguments);
    };

    $.fn.hide = function () {
        this.each(function () {
            $(this).attr("data-jquery-display-state", "hidden");
        });

        return originalHide.apply(this, arguments);
    };

    Vue.mixin({
        updated() {
            const root = this.$el;

            if (!root || root.nodeType !== 1) {
                return;
            }

            let elements = $(root).find(
                "[data-jquery-display-state]"
            );

            if ($(root).is("[data-jquery-display-state]")) {
                elements = elements.add(root);
            }

            elements.each(function () {
                const state = $(this).attr(
                    "data-jquery-display-state"
                );

                if (state === "visible") {
                    originalShow.call($(this));
                } else if (state === "hidden") {
                    originalHide.call($(this));
                }
            });
        }
    });
}