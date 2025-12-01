   @include('edu-app.layout.navbar')

    <section class="checkout-section">
        <div class="container">
            <div class="row g-4">
                <!-- نموذج الدفع -->
                <div class="col-lg-8">
                    <div class="checkout-card">
                        <h3 class="checkout-card-title">
                            <i data-lucide="credit-card" class="icon-sm"></i>
                            معلومات الدفع
                        </h3>

                        <!-- طرق الدفع -->
                        <div class="payment-methods mb-4">
                            <label class="payment-method">
                                <input type="radio" name="payment" value="credit-card" checked>
                                <span class="payment-content">
                                    <i data-lucide="credit-card" class="icon-md"></i>
                                    <div>
                                        <strong>بطاقة ائتمانية</strong>
                                       <a class="btn btn-primary" href="{{ route("payment.create") }}">ادفع الان </a>
                                    </div>
                                </span>
                            </label>

                        </div>

                        <!-- نموذج البطاقة -->

                    </div>

                    <!-- معلومات الفواتير -->

</div>
</div>
</div>
</div>            <!-- ملخص الطلب -->

        </div>
    </div>
</section><!-- Footer -->



@include('edu-app.layout.footer')
