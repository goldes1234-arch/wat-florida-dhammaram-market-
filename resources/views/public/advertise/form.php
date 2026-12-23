<div class="container-narrow" style="padding:0;">
  <div class="page-header">
    <h1><?= __('ads.public_form_title') ?></h1>
  </div>
  <p class="text-muted mb-6"><?= __('ads.public_form_subtitle') ?></p>

  <div class="card">
    <form method="post" action="<?= base_url('advertise') ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="hp-field"><label for="advertise-website">Website</label><input id="advertise-website" type="text" name="website" tabindex="-1" autocomplete="off"></div>

      <div class="form-group">
        <label for="ad-business-name"><?= __('settings.ads_business_name') ?></label>
        <input id="ad-business-name" type="text" name="business_name" class="form-control" autocomplete="organization" value="<?= e(old('business_name')) ?>" required>
      </div>

      <div class="form-group">
        <label for="ad-description"><?= __('ads.public_form_description') ?></label>
        <textarea id="ad-description" name="description" class="form-control" rows="4" required><?= e(old('description')) ?></textarea>
        <p class="form-hint"><?= __('ads.public_form_description_hint') ?></p>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="ad-contact-name"><?= __('ads.public_form_contact_name') ?></label>
          <input id="ad-contact-name" type="text" name="contact_name" class="form-control" autocomplete="name" value="<?= e(old('contact_name')) ?>" required>
        </div>
        <div class="form-group">
          <label for="ad-contact-phone"><?= __('ads.public_form_contact_phone') ?></label>
          <input id="ad-contact-phone" type="tel" name="contact_phone" class="form-control" autocomplete="tel" inputmode="tel" value="<?= e(old('contact_phone')) ?>" required>
        </div>
      </div>

      <div class="form-group">
        <label for="ad-link-url"><?= __('settings.ads_link_url') ?></label>
        <input id="ad-link-url" type="url" name="link_url" class="form-control" value="<?= e(old('link_url')) ?>" placeholder="https://…" autocomplete="url">
        <p class="form-hint"><?= __('settings.ads_link_url_hint') ?></p>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="ad-phone"><?= __('ads.field_phone') ?> <span class="optional-tag">(<?= __('common.optional') ?>)</span></label>
          <input id="ad-phone" type="tel" name="phone" class="form-control" autocomplete="tel" inputmode="tel" value="<?= e(old('phone')) ?>" placeholder="+1 407 555 0123">
          <p class="form-hint"><?= __('ads.field_phone_hint') ?></p>
        </div>
        <div class="form-group">
          <label for="ad-line-url"><?= __('ads.field_line') ?> <span class="optional-tag">(<?= __('common.optional') ?>)</span></label>
        <input id="ad-line-url" type="url" name="line_url" class="form-control" value="<?= e(old('line_url')) ?>" placeholder="https://line.me/ti/p/…" autocomplete="url">
          <p class="form-hint"><?= __('ads.field_line_hint') ?></p>
        </div>
      </div>

      <div class="form-group">
        <label for="ad-map-url"><?= __('ads.field_map') ?> <span class="optional-tag">(<?= __('common.optional') ?>)</span></label>
        <input id="ad-map-url" type="url" name="map_url" class="form-control" value="<?= e(old('map_url')) ?>" placeholder="https://maps.app.goo.gl/…" autocomplete="url">
        <p class="form-hint"><?= __('ads.field_map_hint') ?></p>
      </div>

      <div class="form-group">
        <label for="ad-images"><?= __('settings.ads_image') ?></label>
        <input id="ad-images" type="file" name="images[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple required data-shrink-max="1800">
        <p class="form-hint"><?= __('settings.ads_size_hint') ?></p>
      </div>

      <button type="submit" class="btn btn-primary btn-lg btn-block"><?= __('ads.public_form_submit') ?></button>
    </form>
  </div>
</div>
