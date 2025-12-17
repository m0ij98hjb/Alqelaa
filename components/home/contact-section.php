<?php include 'layout/glass.php'; ?>

<!-- Section Contact -->
<section id="contact" class="contact-section">
  <!-- Welcome Screen -->
  <div class="welcome-screen">
    <h1>أينما كنت سترى القلاع..<br> معكم لإجابة استفساراتكم.</h1>
    <button class="start-btn">
      <?php
      $content = '<p class="btn-text">دعنا نتواصل معك</p>';
      renderGlassSurface($content);
      ?>
    </button>
  </div>

  <div class="container">
    <!-- Contact Form -->
    <div class="contact-form-wrapper">
      <div class="row text-center mb-5">
        <div class="col-12">
          <h2 class="section-title text-white fade-up">تواصل معنا</h2>
          <p class="section-subtitle text-light fade-up">نحن هنا للإجابة على استفساراتكم وتلبية احتياجاتكم</p>
        </div>
      </div>
      <div class="row form-screen">
        <div class="col-md-4 right-content">
          <?php
          $content = ' <h3 class="contact-title">نحن سعداء بتواصلكم مع شركة القلاع للمقاولات العامة</h3>';
          renderGlassSurface($content);
          include 'layout/glass.php'
            ?>
        </div>
        <div class="col-lg-8">
          <div class="p-5">
            <form class="contact-form fade-up">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="fullName" class="form-label">الاسم الكامل</label>
                  <input type="text" id="fullName" class="form-control" placeholder="يرجى كتابة اسمك الكامل" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="email" class="form-label">وسيلة التواصل</label>
                  <input type="text" id="email" class="form-control" placeholder="رقم الجوال / البريد الإلكتروني"
                    required>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="projectType" class="form-label">نوع المشروع الحالي</label>
                  <input type="text" id="projectType" class="form-control"
                    placeholder="مثال: مبنى سكني، مشروع بنية تحتية، صيانة، إلخ" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="projectLocation" class="form-label">موقع المشروع</label>
                  <input type="text" id="projectLocation" class="form-control" placeholder="يرجى إدخال موقع المشروع"
                    required>
                </div>
              </div>
              <div class="row mb-3">
                <div class="col-12">
                  <label for="projectDetails" class="form-label">تفاصيل المشروع</label>
                  <textarea id="projectDetails" class="form-control" rows="5"
                    placeholder="شاركنا تفاصيل المشروع أو استفسارك" required></textarea>
                </div>
              </div>
              <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary-custom send">إرسال الطلب</button>
              </div>
            </form>

            <button class="cancel-btn mt-3">
              <?php
              $content = '<p class="btn-text">إلغاء</p>';
              renderGlassSurface($content);
              include 'layout/glass.php'
                ?>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>