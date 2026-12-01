<?php
/**
 * Template Name: CSIC Georgia Bar Advertising Compliance
 * Description: Fully isolated informational page explaining the Georgia Rules
 * of Professional Conduct governing lawyer advertising and how CSIC Services
 * builds legal-vertical marketing to respect them. Linked to from every
 * "Legal CSIC" (slug legal-csic) category blog post via functions.php's
 * csic_get_georgia_bar_compliance_url().
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root { --primary: #066aab; }

        #legal-shield {
            font-family: ui-sans-serif, system-ui, -apple-system, sans-serif !important;
            font-size: 14px !important;
            line-height: 1.6 !important;
            color: #374151 !important;
            background-color: #ffffff;
            text-align: left;
        }

        #legal-shield h1 { font-size: 36px !important; font-weight: 800 !important; color: #111827 !important; line-height: 1.2 !important; }
        #legal-shield h2 { font-size: 22px !important; font-weight: 700 !important; color: #111827 !important; margin-top: 40px !important; margin-bottom: 14px !important; }
        #legal-shield h3 { font-size: 16px !important; font-weight: 700 !important; color: #111827 !important; margin-top: 24px !important; margin-bottom: 8px !important; }
        #legal-shield p { margin-bottom: 16px !important; }
        #legal-shield li { margin-bottom: 10px !important; }

        .bg-primary { background-color: var(--primary) !important; }
        .text-primary { color: var(--primary) !important; }
        .border-primary { border-color: var(--primary) !important; }

        .compliance-content { max-width: 820px; margin: 0 auto; padding: 60px 20px 80px; }
        .rule-card { border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; background: #f9fafb; }
        .rule-card h3 { color: var(--primary) !important; }
        .disclaimer-box { border-left: 4px solid var(--primary); background: #eff6ff; padding: 16px 20px; border-radius: 0 8px 8px 0; font-size: 13px !important; color: #1f2937 !important; }

        html { margin-top: 0 !important; scroll-behavior: smooth; }
    </style>
    <?php wp_head(); ?>
</head>
<body class="bg-white">

<div id="legal-shield">

    <nav class="bg-white border-b py-4">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <div class="text-xl font-bold text-primary tracking-tighter uppercase">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="text-decoration:none; color:inherit;">
                    CSIC<span class="text-gray-700">SERVICES</span>
                </a>
            </div>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-gray-500 hover:text-primary text-sm font-bold transition">
                ← Back to Home
            </a>
        </div>
    </nav>

    <main class="compliance-content">
        <h1><?php the_title(); ?></h1>
        <p class="text-gray-500 text-sm uppercase tracking-widest font-bold mt-2 mb-10">How CSIC Services approaches attorney-advertising compliance for Georgia law-firm clients</p>

        <h2>Why this page exists</h2>
        <p>
            Lawyers who hire a marketing or technology vendor remain personally responsible for ensuring that
            everything published on their behalf &mdash; ads, landing pages, blog content, email, and social
            posts &mdash; complies with the Georgia Rules of Professional Conduct. Because CSIC Services builds
            and runs that marketing for law firm clients, we design our process around those rules rather than
            treating them as the firm's problem alone. This page explains, at a plain-English level, the rules
            we pay closest attention to and how our workflow is built to respect them.
        </p>

        <h2>Georgia Rules of Professional Conduct we design around</h2>

        <div class="rule-card">
            <h3>Rule 7.1 &mdash; Communications Concerning a Lawyer's Services</h3>
            <p>A lawyer's communications about their services must not be false or misleading. We avoid copy that
            overstates outcomes, implies guaranteed results, or makes comparisons that can't be substantiated.</p>
        </div>

        <div class="rule-card">
            <h3>Rule 7.2 &mdash; Advertising</h3>
            <p>Lawyer advertising is permitted through public media, subject to recordkeeping and disclosure
            requirements. We keep copies/records of the ad creative and targeting we run for a firm and make
            sure firm name and a responsible attorney are identifiable in paid campaigns.</p>
        </div>

        <div class="rule-card">
            <h3>Rule 7.3 &mdash; Direct Contact with Prospective Clients</h3>
            <p>Live, real-time solicitation of a specific person who has not sought out the firm (in-person,
            phone, or targeted live chat aimed at someone with a known specific legal problem) is tightly
            restricted. Our campaigns are built around people actively searching or opting in &mdash; not
            real-time solicitation of identified individuals.</p>
        </div>

        <div class="rule-card">
            <h3>Rule 7.4 &mdash; Communication of Fields of Practice</h3>
            <p>Claims of specialization or certification are limited to what the attorney is actually certified
            or qualified to state. We don't add "specialist," "expert," or certification language to a firm's
            site or ads unless the firm has confirmed it's accurate and permitted.</p>
        </div>

        <div class="rule-card">
            <h3>Rule 7.5 &mdash; Firm Names and Letterheads</h3>
            <p>A firm's name, trade name, and letterhead must not be misleading about who practices there or
            imply a partnership or affiliation that doesn't exist. We use the firm's verified legal name and
            attorney roster rather than inventing branding that misstates firm structure.</p>
        </div>

        <h2>Testimonials, reviews, and case results</h2>
        <p>
            Where a firm's site or ads include client testimonials, reviews, or descriptions of past case
            results, we include a disclaimer that past results do not guarantee or predict a similar outcome in
            any future matter &mdash; consistent with Georgia's guidance on result-based advertising.
        </p>

        <h2>Our internal process</h2>
        <p>Before legal-vertical marketing assets go live, our workflow includes:</p>
        <ul class="list-disc pl-6">
            <li>A plain-language review of ad and landing-page copy against Rules 7.1&ndash;7.5 above.</li>
            <li>Required disclaimers on testimonials, reviews, and case-result content.</li>
            <li>Confirming specialization/certification claims with the firm before publishing them.</li>
            <li>Keeping the firm's name and a responsible attorney identifiable in every published campaign.</li>
            <li>Routing anything outside our knowledge &mdash; e.g., a firm's specific certification status, or a
                jurisdiction-specific question &mdash; back to the firm's own ethics counsel rather than guessing.</li>
        </ul>

        <div class="disclaimer-box mt-10">
            <strong>Not legal advice.</strong> CSIC Services is a marketing and technology vendor, not a law firm,
            and this page is informational only &mdash; it is not legal advice and doesn't replace a firm's own
            ethics counsel. The Georgia Rules of Professional Conduct are maintained by the State Bar of
            Georgia; firms should confirm current rule text and any Formal Advisory Opinions directly with the
            State Bar or their own counsel before relying on any summary here, including this one.
        </div>

        <p class="mt-10">
            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="text-primary font-bold">Questions about how we handle compliance for your firm? Contact us →</a>
        </p>
    </main>

    <footer class="bg-gray-900 text-gray-400 py-12 border-t border-gray-800 mt-10">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-4 gap-8">
            <div class="col-span-2">
                <div class="text-white text-xl font-bold mb-4 uppercase tracking-tighter">CSIC SERVICES</div>
                <p class="text-sm leading-relaxed max-w-sm">
                    Headquartered in Kennesaw, GA, serving law firms across Atlanta and the state of Georgia.
                    We provide the technical infrastructure and performance marketing needed to
                    compete in local legal search.
                </p>
            </div>

            <div>
                <h4 class="text-white font-bold mb-4">Legal & Privacy</h4>
                <ul class="text-sm space-y-2">
                    <li><a href="/impressum" class="hover:text-white transition">Impressum (Legal Notice)</a></li>
                    <li><a href="/privacy" class="hover:text-white transition">Privacy Policy (Global)</a></li>
                    <li><a href="/terms" class="hover:text-white transition">Terms of Service (AGB)</a></li>
                    <li><a href="https://csicservices.com/elementor-5228/" class="hover:text-white transition">Cookie Policy</a></li>
                    <li><a href="<?php echo esc_url( get_permalink() ); ?>" class="hover:text-white transition font-semibold">Georgia Bar Advertising Compliance</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-4">Connect</h4>
                <p class="text-[10px] mt-6 uppercase tracking-widest opacity-50">
                    Member of Global Growth Collective
                </p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 mt-12 pt-8 border-t border-gray-800 text-[10px] uppercase tracking-[0.2em] flex flex-col md:flex-row justify-between items-center gap-4">
            <span>© <?php echo date('Y'); ?> CSIC Services. All Rights Reserved.</span>
            <span class="text-gray-500">Security: SSL Encrypted • GDPR Compliant • CCPA Ready</span>
        </div>
    </footer>

</div>

<?php wp_footer(); ?>
</body>
</html>
