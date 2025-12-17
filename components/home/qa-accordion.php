<?php include 'layout/glass.php'; ?>

<section class="py-5 qa-section">
  <div class="container">
    <div class="row text-center mb-5">
      <div class="col-4">
        <div class="section-title-container">
          <?php
          $content = ' <h2 class="section-title fade-up">هل <br /> لديك أي  <br /> استفسارات؟</h2>';
          renderGlassSurface($content); // Corrected function call syntax
          ?>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="accordion fade-up" id="faqAccordion">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button accordion-btn" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                ما هي أنواع المشاريع التي تنفذونها؟
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show">
              <div class="accordion-body">
                نقوم بتنفيذ مشاريع متنوعة تشمل المباني السكنية والتجارية والصناعية،
                بالإضافة إلى مشاريع البنية التحتية مثل الطرق والجسور وشبكات المياه والكهرباء.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                كم تستغرق مدة تنفيذ المشروع؟
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse">
              <div class="accordion-body">
                تعتمد مدة التنفيذ على حجم ونوع المشروع. نقوم بوضع جدول زمني واضح ومحدد لكل مشروع
                مع الالتزام الكامل بالمواعيد المتفق عليها.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                هل تقدمون ضماناً على أعمالكم؟
              </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse">
              <div class="accordion-body">
                نعم، نقدم ضماناً شاملاً على جميع أعمالنا وفقاً لمعايير الجودة العالمية،
                مع خدمة ما بعد البيع والصيانة الدورية.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                كيف يمكنني الحصول على عرض سعر؟
              </button>
            </h2>
            <div id="faq4" class="accordion-collapse collapse">
              <div class="accordion-body">
                يمكنك التواصل معنا عبر النموذج أدناه أو الاتصال المباشر،
                وسيقوم فريقنا بزيارة الموقع وتقديم عرض سعر مفصل ومجاني.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>