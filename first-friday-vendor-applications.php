<?php require_once __DIR__.'/includes/config.php'; $page_slug='first-friday-vendor-applications'; $title='Vendor Applications | Lycoming Arts'; $description=''; require __DIR__.'/includes/header.php'; ?>
<section class="page-heading"><p class="eyebrow">Williamsport First Friday™</p><h1>Vendor Applications</h1></section>
<section class="content ff-content">
  <p class="lead">Join our downtown celebration of art, food and community. Choose the appropriate application below.</p>
  <nav aria-label="Application forms" style="display:flex;flex-wrap:wrap;gap:12px;margin:24px 0 32px">
    <a class="button" href="#vendor-application">Vendor Application ↓</a>
    <a class="button" href="#non-profit-application">Non-Profit Application ↓</a>
  </nav>
  <section id="vendor-application" style="scroll-margin-top:24px" aria-labelledby="vendor-heading">
    <h2 id="vendor-heading">Vendor Applications are closed for 2026. Submit the form below to contact us.</h2>
    <p><a href="<?=e($base)?>/first-friday-faq">Review vendor requirements and FAQs</a> · <a href="https://docs.google.com/forms/d/e/1FAIpQLSd5hKMpDG7KuVBFiVo3fgRvSfJt4iISrx3ogWH2Jb3h4GQ4Iw/viewform">Open form in a separate window</a></p>
    <iframe class="vendor-form" title="Vendor Applications are Closed - Check Back in April 2027" src="https://www.cognitoforms.com/f/1zmgNzcw5E6m8dk1DznF7Q/20" width="800" height="3649" style="border:0">Loading…</iframe>
  </section>
  <section id="non-profit-application" style="scroll-margin-top:24px;border-top:1px solid var(--line);padding-top:36px;margin-top:36px" aria-labelledby="non-profit-heading">
    <h2 id="non-profit-heading">Non-Profit Applications are closed for 2026.</h2>
    <p><a href="https://docs.google.com/forms/d/e/1FAIpQLSc0ksuurf2EgIPtxIImnFWpCm0WkTXS79-TEQ6yM83Xe6jW7A/viewform">Open form in a separate window</a> · <a href="#vendor-application">Back to Vendor Application</a></p>
    <iframe class="vendor-form" title="Williamsport First Friday non-profit application" src="https://www.cognitoforms.com/f/1zmgNzcw5E6m8dk1DznF7Q/20" width="800" height="2063" style="border:0" loading="lazy">Loading…</iframe>
  </section>
</section>

<?php require __DIR__.'/includes/footer.php'; ?>
