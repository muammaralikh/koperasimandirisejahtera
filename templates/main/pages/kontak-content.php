<?php
// File: templates/main/pages/kontak-content.php
?>

<div class="breadcrumbs">
    <div class="container">
        <h2>Hubungi Kami</h2>
    </div>
</div>
<section id="contact" class="contact section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="contact-main-wrapper">

            <div class="map-wrapper">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15827.84275985868!2d109.26257315!3d-7.3575608!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e655f1a82f33333%3A0x8613eb53112d385e!2sDukuhwaluh%2C%20Kec.%20Kembaran%2C%20Kabupaten%20Banyumas%2C%20Jawa%20Tengah!5e0!3m2!1sid!2sid!4v1663333333333!5m2!1sid!2sid"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <div class="contact-content">
                <div class="contact-cards-container" data-aos="fade-up" data-aos-delay="300">

                    <div class="contact-card">
                        <div class="icon-box"><i class="bi bi-geo-alt"></i></div>
                        <div class="contact-text">
                            <h4>Lokasi</h4>
                            <p>Desa Dukuhwaluh RT 06 / RW 07, Kec. Kembaran, Banyumas</p>
                        </div>
                    </div>

                    <div class="contact-card">
                        <div class="icon-box"><i class="bi bi-envelope"></i></div>
                        <div class="contact-text">
                            <h4>Email</h4>
                            <p>kms.dukuhwaluh@gmail.com</p>
                        </div>
                    </div>

                    <div class="contact-card">
                        <div class="icon-box"><i class="bi bi-telephone"></i></div>
                        <div class="contact-text">
                            <h4>Telepon</h4>
                            <p>0822-2828-2433<br>0813-1840-9870</p>
                        </div>
                    </div>

                </div>

                <div class="contact-form-container" data-aos="fade-up" data-aos-delay="400">
                    <h3>Kirim Pesan</h3>
                    <p>Jika ada pertanyaan, kritik, atau saran, jangan ragu untuk menghubungi kami melalui formulir di
                        bawah ini.</p>

                    <form action="<?php echo BASE_URL; ?>/forms/contact.php" method="post" class="php-email-form">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <input type="text" name="name" class="form-control" id="name" placeholder="Nama Anda"
                                    required>
                            </div>
                            <div class="col-md-6 form-group mt-3 mt-md-0">
                                <input type="email" class="form-control" name="email" id="email"
                                    placeholder="Email Anda" required>
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <input type="text" class="form-control" name="subject" id="subject"
                                placeholder="Subjek Pesan" required>
                        </div>
                        <div class="form-group mt-3">
                            <textarea class="form-control" name="message" rows="5" placeholder="Isi Pesan"
                                required></textarea>
                        </div>
                        <div class="my-3">
                            <div class="loading">Loading</div>
                            <div class="error-message"></div>
                            <div class="sent-message">Pesan Anda telah terkirim. Terima kasih!</div>
                        </div>
                        <div class="form-submit">
                            <button type="submit">Kirim Pesan</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>```