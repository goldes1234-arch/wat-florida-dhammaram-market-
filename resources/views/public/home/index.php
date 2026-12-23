<?php
use App\Services\EventStatusService;
$heroBannerUrl = !empty($settings['hero_banner_image']) ? upload_url($settings['hero_banner_image']) : null;
?>

<?php if ($heroBannerUrl): ?>
  <div class="hero-banner-media" style="margin:-36px -20px 0;background-image:url('<?= $heroBannerUrl ?>')">
    <img src="<?= e($heroBannerUrl) ?>" alt="<?= e(($settings['org_name'] ?: __('common.app_name')) . ' — ' . __('public.gallery_title')) ?>" fetchpriority="high">
  </div>
<?php endif; ?>
<?php
$orgName = $settings['org_name'] ?: __('common.app_name');
$cancelDays = (int) \App\Services\BookingService::policyDays()['days'];

// Third stat: real booking numbers only once they are impressive; before that, the date of the next event is more useful.
$nextEventDate = null;
$nextEvent = null;
foreach ($events as $ev) {
    $start = strtotime($ev['start_date']);
    if ($start >= strtotime('today') && ($nextEventDate === null || $start < $nextEventDate)) {
        $nextEventDate = $start;
        $nextEvent = $ev;
    }
}
$visitorEvent = $featuredEvent ?: $nextEvent;
$showBooked = $statBookedCount >= 10;

if ($featuredEvent) {
    $closesAt = strtotime($featuredEvent['booking_close_at']);
    $daysLeft = (int) ceil(($closesAt - time()) / 86400);
    if ($daysLeft <= 0) {
        $closingText = __('public.featured_closing_today');
    } elseif ($daysLeft === 1) {
        $closingText = __('public.featured_closing_tomorrow');
    } else {
        $closingText = __('public.featured_closing_days', ['days' => $daysLeft]);
    }
    $flc = $lotCounts[$featuredEvent['id']] ?? null;
    $featuredImg = event_images($featuredEvent)['card'];
}
$primaryCtaUrl = $featuredEvent ? base_url('events/' . $featuredEvent['slug']) : '#events';
?>
<div class="hero-band" style="margin:<?= $heroBannerUrl ? '0' : '-36px' ?> -20px 32px;padding-left:20px;padding-right:20px;">
  <div class="container" style="padding:0;">
    <div class="hero-grid<?= $featuredEvent ? ' has-event' : '' ?>">
      <div class="hero-copy">
        <span class="hero-eyebrow"><?= icon('sparkle') ?> <?= e(__('common.app_name')) ?></span>
        <h1><?= __('public.hero_title', ['org' => $orgName]) ?></h1>
        <p><?= __('public.tagline') ?></p>

        <div class="hero-actions">
          <a href="<?= $primaryCtaUrl ?>" class="btn btn-primary btn-lg"><?= __('public.hero_cta_book') ?></a>
          <a href="<?= base_url('my-booking') ?>" class="btn btn-secondary btn-lg"><?= __('public.hero_cta_lookup') ?></a>
        </div>

        <ul class="hero-trust">
          <li>✓ <?= __('public.hero_trust_no_signup') ?></li>
          <li>✓ <?= $stripeEnabled ? __('public.hero_trust_pay_card') : __('public.hero_trust_pay_cash') ?></li>
          <li>✓ <?= __('public.hero_trust_cancel', ['days' => $cancelDays]) ?></li>
        </ul>

        <div class="hero-stats">
          <div class="hero-stat">
            <span class="hero-stat-value" data-count="<?= (int) $statEventsCount ?>"><?= (int) $statEventsCount ?></span>
            <span class="hero-stat-label"><?= __('public.stat_events') ?></span>
          </div>
          <div class="hero-stat">
            <span class="hero-stat-value" data-count="<?= (int) $statAvailableLots ?>"><?= (int) $statAvailableLots ?></span>
            <span class="hero-stat-label"><?= __('public.stat_available_lots') ?></span>
          </div>
          <?php if ($showBooked): ?>
            <div class="hero-stat">
              <span class="hero-stat-value"><?= (int) $statBookedCount ?></span>
              <span class="hero-stat-label"><?= __('public.stat_booked') ?></span>
            </div>
          <?php elseif ($nextEventDate !== null): ?>
            <div class="hero-stat">
              <span class="hero-stat-value"><?= e(date('m/d', $nextEventDate)) ?></span>
              <span class="hero-stat-label"><?= __('public.stat_next_event') ?></span>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($featuredEvent): ?>
        <a href="<?= base_url('events/' . $featuredEvent['slug']) ?>" class="hero-event-card">
          <div class="event-card-media<?= $featuredImg ? ' has-image' : '' ?><?= $featuredImg && $featuredImg['cover'] ? ' is-cover' : '' ?>"
               <?= $featuredImg ? 'style="background-image:url(\'' . upload_url($featuredImg['thumb']) . '\')"' : '' ?>>
            <?php if ($featuredImg): ?>
              <img src="<?= upload_url($featuredImg['full']) ?>" alt="<?= e($featuredEvent['name_th']) ?>">
            <?php else: ?>
              <div class="media-placeholder"><?= icon('store') ?> <?= e($featuredEvent['name_th']) ?></div>
            <?php endif; ?>
          </div>
          <div class="featured-event-body">
            <span class="featured-badge"><?= icon('clock') ?> <?= __('public.featured_badge') ?></span>
            <h3><?= e($featuredEvent['name_th']) ?></h3>
            <div class="featured-meta">
              <span><?= icon('calendar') ?> <?= e(date('m/d/Y', strtotime($featuredEvent['start_date']))) ?></span>
              <?php if (!empty($featuredEvent['venue_name'])): ?><span><?= icon('map-pin') ?> <?= e($featuredEvent['venue_name']) ?></span><?php endif; ?>
              <?php if ($flc && $flc['total'] > 0): ?><span><?= icon('ticket') ?> <?= __('public.lots_left', ['count' => $flc['available']]) ?></span><?php endif; ?>
            </div>
            <div class="featured-closing"><?= $closingText ?></div>
            <div><span class="btn btn-primary"><?= __('public.featured_cta') ?></span></div>
          </div>
        </a>
      <?php endif; ?>
    </div>
  </div>
</div>

<section class="home-section home-section-events" aria-labelledby="events-title">
<div id="events" class="scroll-anchor"></div>
<h2 id="events-title" class="section-title"><?= __('public.events_section_title') ?></h2>
<?php if (!$gridEvents): ?>
  <?php if (!$featuredEvent): ?>
    <div class="empty-state">
      <div class="empty-icon"><?= icon('calendar') ?></div>
      <p><?= __('public.no_events') ?></p>
    </div>
  <?php endif; ?>
<?php else: ?>
  <div class="grid grid-cols-3">
    <?php foreach ($gridEvents as $event): ?>
      <?php
      $status = EventStatusService::compute($event);
      $lc = $lotCounts[$event['id']] ?? null;
      ?>
      <?php $cardImg = event_images($event)['card']; ?>
      <a href="<?= base_url('events/' . $event['slug']) ?>" class="event-card" style="text-decoration:none;color:inherit;">
        <div class="event-card-media<?= $cardImg ? ' has-image' : '' ?><?= $cardImg && $cardImg['cover'] ? ' is-cover' : '' ?>"
             <?= $cardImg ? 'style="background-image:url(\'' . upload_url($cardImg['thumb']) . '\')"' : '' ?>>
          <?php if ($cardImg): ?>
            <img src="<?= upload_url($cardImg['thumb']) ?>" alt="<?= e($event['name_th']) ?>" loading="lazy">
          <?php else: ?>
            <div class="media-placeholder"><?= icon('store') ?> <?= e($event['name_th']) ?></div>
          <?php endif; ?>
          <div class="status-overlay">
            <span class="<?= EventStatusService::badgeClass($status) ?>"><?= EventStatusService::label($status) ?></span>
          </div>
          <?php if ($lc && $lc['total'] > 0): ?>
            <div class="lots-left-overlay">
              <?php if ($lc['available'] <= 0): ?>
                <span class="lots-badge is-full"><?= icon('ticket') ?> <?= __('public.lots_full') ?></span>
              <?php elseif ($lc['available'] <= 5): ?>
                <span class="lots-badge is-low"><?= icon('ticket') ?> <?= __('public.lots_left', ['count' => $lc['available']]) ?></span>
              <?php else: ?>
                <span class="lots-badge is-available"><?= icon('ticket') ?> <?= __('public.lots_left', ['count' => $lc['available']]) ?></span>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
        <div class="event-card-body">
          <h3><?= e($event['name_th']) ?></h3>
          <div class="event-card-meta">
            <span><?= icon('calendar') ?> <?= e(date('m/d/Y', strtotime($event['start_date']))) ?> – <?= e(date('m/d/Y', strtotime($event['end_date']))) ?></span>
            <?php if (!empty($event['venue_name'])): ?><span><?= icon('map-pin') ?> <?= e($event['venue_name']) ?></span><?php endif; ?>
          </div>
          <div class="event-card-footer">
            <span class="btn btn-secondary btn-sm btn-block"><?= __('public.event_detail_title') ?></span>
          </div>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if (!empty($pastEvents)): ?>
  <details class="past-events">
    <summary><?= __('public.past_events_title', ['count' => (string) count($pastEvents)]) ?></summary>
    <ul>
      <?php foreach ($pastEvents as $pe): ?>
        <li><a href="<?= base_url('events/' . $pe['slug']) ?>"><?= e($pe['name_th']) ?></a> <span class="text-muted"><?= e(date('m/d/Y', strtotime($pe['start_date']))) ?></span></li>
      <?php endforeach; ?>
    </ul>
  </details>
<?php endif; ?>
</section>

<?php if (!empty($settings['line_oa_id']) || !empty($settings['org_email'])): ?>
  <div class="follow-banner">
    <div>
      <h3><?= __('public.follow_title') ?></h3>
      <p><?= __('public.follow_text') ?></p>
    </div>
    <div class="follow-banner-actions">
      <?php if (!empty($settings['line_oa_id'])): ?>
        <a href="https://line.me/R/ti/p/<?= rawurlencode($settings['line_oa_id']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary"><?= icon('message-circle') ?> <?= __('public.follow_line') ?></a>
      <?php endif; ?>
      <?php if (!empty($settings['org_email'])): ?>
        <a href="mailto:<?= e($settings['org_email']) ?>" class="btn btn-secondary"><?= icon('mail') ?> <?= __('public.follow_email') ?></a>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<?php if ($visitorEvent || $galleryPhotos || !empty($settings['line_oa_id'])): ?>
  <div class="visitor-strip">
    <strong><?= __('public.visitor_title') ?></strong>
    <div class="visitor-links">
      <?php if ($visitorEvent): ?>
        <a href="<?= base_url('events/' . $visitorEvent['slug']) ?>"><?= __('public.visitor_event') ?></a>
      <?php endif; ?>
      <?php if ($galleryPhotos): ?>
        <a href="<?= base_url('gallery') ?>"><?= __('public.visitor_gallery') ?></a>
      <?php endif; ?>
      <?php if (!empty($settings['line_oa_id'])): ?>
        <a href="https://line.me/R/ti/p/<?= rawurlencode($settings['line_oa_id']) ?>" target="_blank" rel="noopener noreferrer"><?= __('public.visitor_line') ?></a>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<section class="home-section home-section-process" aria-labelledby="how-it-works-title">
<h2 id="how-it-works-title" class="section-title"><?= __('public.how_it_works_title') ?></h2>
<div class="how-it-works">
  <div class="how-it-works-step">
    <span class="step-number">1</span>
    <span class="step-icon-badge"><?= icon('store') ?></span>
    <h4><?= __('public.how_it_works_step1_title') ?></h4>
    <p><?= __('public.how_it_works_step1_desc') ?></p>
  </div>
  <div class="how-it-works-step">
    <span class="step-number">2</span>
    <span class="step-icon-badge"><?= icon('ticket') ?></span>
    <h4><?= __('public.how_it_works_step2_title') ?></h4>
    <p><?= __('public.how_it_works_step2_desc') ?></p>
  </div>
  <div class="how-it-works-step">
    <span class="step-number">3</span>
    <span class="step-icon-badge"><?= icon('credit-card') ?></span>
    <h4><?= __('public.how_it_works_step3_title') ?></h4>
    <p><?= __('public.how_it_works_step3_desc') ?></p>
  </div>
</div>
</section>

<?php if (!empty($advertisements)): ?>
  <section class="home-section home-section-shops">
    <?= partial('ads_section', ['advertisements' => $advertisements]) ?>
  </section>
<?php else: ?>
  <?= partial('ads_section', ['advertisements' => $advertisements]) ?>
<?php endif; ?>

<?php
// Atmosphere photos only (event posters live on their own event cards). With 8+ photos the big tile
// cross-fades through the first three; otherwise it is a single photo. The rest sit in the page as hidden
// lightbox entries so the viewer can step through every photo.
$galleryTotal = count($galleryPhotos);
$rotating = $galleryTotal >= 8;
$bigPhotos = array_slice($galleryPhotos, 0, $rotating ? 3 : 1);
$smallPhotos = array_slice($galleryPhotos, count($bigPhotos), 4);
$restPhotos = array_slice($galleryPhotos, count($bigPhotos) + 4);
$thumbOf = static fn (array $gp): string => upload_url($gp['thumb_path'] ?: $gp['image_path']);
$lightboxAttrs = static fn (array $gp): string => 'data-lightbox-src="' . e(upload_url($gp['image_path'])) . '" data-lightbox-group="home-gallery" data-caption="' . e($gp['caption'] ?? '') . '" data-thumb="' . e($thumbOf($gp)) . '"';
?>
<?php if ($galleryTotal): ?>
  <section class="home-section home-section-gallery" aria-labelledby="gallery-title">
  <div class="ads-section-header">
    <h2 id="gallery-title" class="section-title" style="margin-bottom:0;"><?= __('public.gallery_title') ?></h2>
    <?php if ($galleryTotal > 5): ?>
      <a href="<?= base_url('gallery') ?>" class="ads-list-shop-link"><?= __('public.gallery_view_all', ['count' => (string) $galleryTotal]) ?> &rarr;</a>
    <?php endif; ?>
  </div>
  <div class="photo-mosaic mosaic-n-<?= 1 + count($smallPhotos) ?>">
    <?php if ($rotating): ?>
      <div class="mosaic-tile is-rotating" id="mosaicRotator">
        <?php foreach ($bigPhotos as $k => $gp): ?>
          <a href="#" class="mosaic-slide<?= $k === 0 ? ' is-active' : '' ?>" <?= $lightboxAttrs($gp) ?>>
            <img src="<?= e(upload_url($gp['image_path'])) ?>" alt="<?= e($gp['caption'] ?: __('public.gallery_title')) ?>" loading="<?= $k === 0 ? 'eager' : 'lazy' ?>">
            <?php if (!empty($gp['caption'])): ?><span class="mosaic-caption"><?= e($gp['caption']) ?></span><?php endif; ?>
          </a>
        <?php endforeach; ?>
        <button type="button" class="mosaic-rotation-toggle" aria-pressed="false" aria-label="<?= e(__('public.gallery_autoplay_pause_action')) ?>" title="<?= e(__('public.gallery_autoplay_pause_action')) ?>" data-pause-label="<?= e(__('public.gallery_autoplay_pause_action')) ?>" data-resume-label="<?= e(__('public.gallery_autoplay_resume_action')) ?>">
          <span class="mosaic-toggle-state is-playing"><?= icon('pause') ?><span><?= e(__('public.gallery_autoplay_playing')) ?></span></span>
          <span class="mosaic-toggle-state is-paused"><?= icon('play') ?><span><?= e(__('public.gallery_autoplay_paused')) ?></span></span>
        </button>
      </div>
    <?php else: ?>
      <?php $gp = $bigPhotos[0]; ?>
      <a href="#" class="mosaic-tile" <?= $lightboxAttrs($gp) ?>>
        <img src="<?= e(upload_url($gp['image_path'])) ?>" alt="<?= e($gp['caption'] ?: __('public.gallery_title')) ?>" loading="lazy">
        <?php if (!empty($gp['caption'])): ?><span class="mosaic-caption"><?= e($gp['caption']) ?></span><?php endif; ?>
      </a>
    <?php endif; ?>

    <?php foreach ($smallPhotos as $i => $gp): ?>
      <?php $isMoreTile = ($i === count($smallPhotos) - 1 && $restPhotos); ?>
      <a href="<?= $isMoreTile ? e(base_url('gallery')) : '#' ?>" class="mosaic-tile" <?= $isMoreTile ? '' : $lightboxAttrs($gp) ?>>
        <img src="<?= e($thumbOf($gp)) ?>" alt="<?= e($gp['caption'] ?: __('public.gallery_title')) ?>" loading="lazy">
        <?php if (!empty($gp['caption']) && !$isMoreTile): ?><span class="mosaic-caption"><?= e($gp['caption']) ?></span><?php endif; ?>
        <?php if ($isMoreTile): ?><span class="mosaic-more">+<?= count($restPhotos) ?><small><?= __('public.gallery_see_all') ?></small></span><?php endif; ?>
      </a>
    <?php endforeach; ?>

    <?php foreach (($restPhotos ? array_merge([end($smallPhotos)], $restPhotos) : []) as $gp): ?>
      <a href="#" hidden <?= $lightboxAttrs($gp) ?>></a>
    <?php endforeach; ?>
  </div>
  </section>
<?php endif; ?>

<section class="home-section home-section-faq" aria-labelledby="faq-title">
<h2 id="faq-title" class="section-title"><?= __('public.faq_title') ?></h2>
<div class="faq-section">
  <details class="faq-item">
    <summary><?= __('public.faq_q1') ?></summary>
    <div class="faq-answer"><?= __('public.faq_a1') ?></div>
  </details>
  <details class="faq-item">
    <summary><?= __('public.faq_q2') ?></summary>
    <div class="faq-answer">
      <?= __('public.faq_a2') ?>
      <ul>
        <li><?= payment_method_label('onsite_cash') ?></li>
        <?php if (!empty($stripeEnabled)): ?><li><?= payment_method_label('stripe') ?></li><?php endif; ?>
      </ul>
    </div>
  </details>
  <details class="faq-item">
    <summary><?= __('public.faq_q3') ?></summary>
    <div class="faq-answer"><?= __('public.faq_a3', ['days' => (int) ($settings['cancellation_cutoff_days'] ?? 3)]) ?></div>
  </details>
  <details class="faq-item">
    <summary><?= __('public.faq_q4') ?></summary>
    <div class="faq-answer"><?= __('public.faq_a4') ?></div>
  </details>
  <details class="faq-item">
    <summary><?= __('public.faq_q5') ?></summary>
    <div class="faq-answer"><?= __('public.faq_a5') ?></div>
  </details>
</div>

<div class="contact-cta-banner">
  <div>
    <h3><?= __('public.contact_banner_title') ?></h3>
    <p><?= __('public.contact_banner_text') ?></p>
  </div>
  <a href="<?= base_url('contact') ?>" class="btn btn-lg"><?= __('public.contact_banner_button') ?></a>
</div>
</section>
