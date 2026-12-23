<div class="container-narrow" style="padding:0;">
  <h1><?= __('public.search_title') ?></h1>
  <p class="text-muted"><?= __('public.search_hint') ?></p>

  <div class="card mb-6">
    <div class="card-header"><h3><?= __('public.search_by_code') ?></h3></div>
    <form method="post" action="<?= base_url('my-booking') ?>">
      <?= csrf_field() ?>
      <div class="form-group">
        <label for="lookup-booking-code"><?= __('booking.code') ?></label>
        <input id="lookup-booking-code" type="text" name="booking_code" class="form-control" placeholder="TM-XXXXXX" style="text-transform:uppercase;" autocomplete="off" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block"><?= __('public.search_button') ?></button>
    </form>
  </div>

  <div class="card">
    <div class="card-header"><h3><?= __('public.search_by_phone_email') ?></h3></div>
    <form method="post" action="<?= base_url('my-booking') ?>">
      <?= csrf_field() ?>
      <div class="form-group">
        <label for="lookup-phone"><?= __('booking.booker_phone') ?></label>
        <input id="lookup-phone" type="tel" name="phone" class="form-control" autocomplete="tel" inputmode="tel">
      </div>
      <div class="form-group">
        <label for="lookup-email"><?= __('booking.booker_email') ?></label>
        <input id="lookup-email" type="email" name="email" class="form-control" autocomplete="email">
      </div>
      <button type="submit" class="btn btn-secondary btn-block"><?= __('public.search_button') ?></button>
    </form>
  </div>
</div>
