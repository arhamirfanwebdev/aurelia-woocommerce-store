(function ($) {
  'use strict';
  $(document).on('click', '.aurelia-quick-add', function (e) {
    e.preventDefault();
    const btn = $(this);
    const productId = btn.data('product-id');

    $.post(aureliaCart.ajaxUrl, {
      action: 'aurelia_add_to_cart',
      nonce: aureliaCart.nonce,
      product_id: productId,
      quantity: 1
    }).done(function (res) {
      if (res.success) {
        $('.aurelia-cart-count').text(res.data.cart_count);
        $('.aurelia-cart-total').html(res.data.cart_total);
      }
    });
  });
})(jQuery);
