<?php if($currentUser->has("financeadmin")): ?>
    <!-- ======= Finance Section ======= -->
    <section id="finace" class="finace">
        <div class="container" data-aos="fade-up">

            <div class="section-title">
            <h2>Finance</h2>
            <p>Quick Financial Statement</p>
            </div>
        </div>
        </section>
    <!-- End Finance Section -->
<?php else: ?>
    <!-- ======= Finance Section ======= -->
    <section id="finace" class="finace" style="background:#f3f5fa">
        <div class="container" data-aos="fade-up">

            <div class="section-title">
            <h2>Finance</h2>
            <p>This module is not available</p>
            </div>
        </div>
        </section>
    <!-- End Finance Section -->
<?php endif ?>