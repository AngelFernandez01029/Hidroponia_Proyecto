(function ($) {
    "use strict";

    // Install + Activate button
    $("#install-activate-button").on("click", function (e) {
        e.preventDefault();

        var button = $(this);
        button.prop("disabled", true)
              .text("Installing & Activating recommended plugins…")
              .addClass("processing-spinner");

        $.post(plant_nursery_localize.ajax_url, {
            action: "plant_nursery_install_and_activate_plugins",
            nonce: plant_nursery_localize.nonce
        }, function (response) {
            if (response.success) {
                window.location.href = plant_nursery_localize.redirect_url;
            } else {
                button.text(response.data?.message || "Installation failed");
            }
        });
    });

})(jQuery);
