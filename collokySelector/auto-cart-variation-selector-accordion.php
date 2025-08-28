<?php
/*
Plugin Name: Auto Cart Variation Selector 5 (Acordeón Compatible)
Description: Selecciona y agrega automáticamente la primera variación al abrir un acordeón de Elementor (.e-n-accordion-item-title).
Version: 2.3
Author: dobleku
*/

add_action('wp_footer', 'auto_cart_swatch_script');
function auto_cart_swatch_script() {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
      const processedForms = new Set();

      // Escuchar clicks en acordeones
      document.querySelectorAll('.e-n-accordion-item-title').forEach(function (accordionHeader) {
        accordionHeader.addEventListener('click', function () {
          // Esperar que se abra el acordeón y se renderice
          setTimeout(() => {
            const form = accordionHeader.closest('.elementor-element').querySelector('form.variations_form');
            if (!form || processedForms.has(form)) return;

            const swatchOptions = form.querySelectorAll('.cfvsw-swatch-inner');
            const addToCartButton = form.querySelector('button.single_add_to_cart_button');

            if (!swatchOptions.length || !addToCartButton) return;

            const firstSwatch = swatchOptions[0];
            if (firstSwatch && !firstSwatch.classList.contains('selected')) {
              firstSwatch.click(); // Seleccionar
              setTimeout(() => {
                form.dispatchEvent(new Event('check_variations'));
                setTimeout(() => {
                  if (!addToCartButton.disabled) {
                    addToCartButton.click(); // Agregar al carrito
                  }
                }, 150);
              }, 100);
            }

            // Evitar doble ejecución
            processedForms.add(form);

            // Activar en clicks futuros
            swatchOptions.forEach(function (swatch) {
              swatch.addEventListener('click', function () {
                setTimeout(() => {
                  form.dispatchEvent(new Event('check_variations'));
                  setTimeout(() => {
                    if (!addToCartButton.disabled) {
                      addToCartButton.click();
                    }
                  }, 150);
                }, 50);
              });
            });
          }, 300); // tiempo para que el contenido del acordeón cargue
        });
      });

      // Mostrar minicart
      jQuery(document.body).on('added_to_cart', function () {
        jQuery('body').addClass('woocommerce-cart-open');
      });
    });
    </script>
    <script>
      document.getElementById("pa_size").value = "opcion2";
    </script>
    <script>
      window.alert = null;
    </script>
    <?php
}
