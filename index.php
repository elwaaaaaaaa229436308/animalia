<?php
/**
 * Animalia - Landing Page
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = SITE_NAME . ' - Every animal. Every owner. One home.';
$showPublicNav = true;
$showPublicFooter = true;

// Get species for display
$species = getSpecies();

include __DIR__ . '/includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <div class="hero-wrap">
        <div>
            <div class="hero-badge">
                <div class="badge-dot"></div>
                <div class="badge-txt">Now live — the world's first animal owner network</div>
            </div>
            <h1 class="hero-h1">Every animal.<br>Every <span class="green">owner.</span><br><span class="grey">One home.</span></h1>
            <p class="hero-sub">The dedicated platform for pet owners, breeders, and farm managers. Connect, manage, and grow — with a community that actually understands your animals.</p>
            <div class="hero-cta">
                <?php if (isLoggedIn()): ?>
                    <a href="<?= url('dashboard') ?>" class="cta-primary">Go to Dashboard →</a>
                <?php else: ?>
                    <button class="cta-primary" onclick="location.href='<?= url('auth/register.php') ?>'">Start for free →</button>
                    <button class="cta-secondary" onclick="alert('Demo coming soon!')">Watch demo</button>
                <?php endif; ?>
            </div>
            <div class="trust">
                <div class="trust-avs">
                    <div class="t-av ta1">SA</div>
                    <div class="t-av ta2">KR</div>
                    <div class="t-av ta3">MF</div>
                    <div class="t-av ta4">LN</div>
                </div>
                <div class="trust-txt">Trusted by <strong>124,000+</strong> animal owners worldwide</div>
            </div>
        </div>

        <div class="app-frame">
            <div class="app-bar">
                <div class="app-dots">
                    <div class="ad r"></div>
                    <div class="ad y"></div>
                    <div class="ad g"></div>
                </div>
                <div class="app-url">animalia.app/feed</div>
                <div style="width:60px;"></div>
            </div>
            <div class="app-body">
                <div class="app-card">
                    <div class="ac-top">
                        <div class="ac-av ta1">SA</div>
                        <div>
                            <div class="ac-name">Sara Ahmed</div>
                            <div class="ac-meta">Dog owner · Cairo · 2h ago</div>
                        </div>
                    </div>
                    <div class="ac-body">Max just turned 3! Health tracker already reminded me about his annual vaccine. Never missed one since joining Animalia.</div>
                    <div class="ac-tags">
                        <span class="ac-tag tag-green">Dogs</span>
                        <span class="ac-tag tag-cyan">Health</span>
                    </div>
                </div>
                <div class="app-card">
                    <div class="ac-top">
                        <div class="ac-av ta3">KR</div>
                        <div>
                            <div class="ac-name">Khalid Rashid</div>
                            <div class="ac-meta">Farm manager · Riyadh · 5h ago</div>
                        </div>
                    </div>
                    <div class="ac-body">Added 40 hens today — livestock tracker updated instantly after scanning. This platform is built different.</div>
                    <div class="ac-tags">
                        <span class="ac-tag tag-orange">Farms</span>
                        <span class="ac-tag tag-green">Poultry</span>
                    </div>
                </div>
                <div class="app-stats">
                    <div class="app-stat"><div class="as-n">124K</div><div class="as-l">Owners</div></div>
                    <div class="app-stat"><div class="as-n">340K</div><div class="as-l">Animals</div></div>
                    <div class="app-stat"><div class="as-n">8.2K</div><div class="as-l">Farms</div></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Strip -->
    <div class="stats-strip">
        <div class="ss-cell"><div class="ss-n">124,000+</div><div class="ss-l">Registered owners</div></div>
        <div class="ss-cell"><div class="ss-n">340,000+</div><div class="ss-l">Animals tracked</div></div>
        <div class="ss-cell"><div class="ss-n">8,200+</div><div class="ss-l">Farms & breeders</div></div>
        <div class="ss-cell"><div class="ss-n">50+</div><div class="ss-l">Animal species</div></div>
        <div class="ss-cell"><div class="ss-n">98%</div><div class="ss-l">User satisfaction</div></div>
    </div>

    <!-- Features Section -->
    <div class="section" id="features">
        <div class="s-label">Platform features</div>
        <div class="s-title">Built for every kind of owner</div>
        <div class="s-sub">One cat or a 500-head farm — Animalia was engineered to handle it all.</div>
        <div class="feat-grid">
            <div class="feat-cell">
                <div class="feat-ico">🐾</div>
                <div class="feat-title">Animal profiles</div>
                <div class="feat-desc">Complete records — breed, age, weight history, vaccination logs, and feeding schedules in one place.</div>
            </div>
            <div class="feat-cell">
                <div class="feat-ico">🌾</div>
                <div class="feat-title">Farm management</div>
                <div class="feat-desc">Full livestock tracking, herd logs, production records, and geo-mapped farm profiles for serious operators.</div>
            </div>
            <div class="feat-cell">
                <div class="feat-ico">🛒</div>
                <div class="feat-title">Marketplace</div>
                <div class="feat-desc">Buy and sell animals, feed, breeding services, and equipment with verified listings and owner ratings.</div>
            </div>
            <div class="feat-cell">
                <div class="feat-ico">💬</div>
                <div class="feat-title">Community feed</div>
                <div class="feat-desc">Share, ask, and learn from thousands of owners. Species-specific groups, expert answers, rich media.</div>
            </div>
            <div class="feat-cell">
                <div class="feat-ico">🩺</div>
                <div class="feat-title">Vet connect</div>
                <div class="feat-desc">Find licensed vets by species and location. Book consultations and attach your animal's records directly.</div>
            </div>
            <div class="feat-cell">
                <div class="feat-ico">🔔</div>
                <div class="feat-title">Smart alerts</div>
                <div class="feat-desc">Vaccine reminders, feeding schedules, breeding windows, health flags — all automated and customizable.</div>
            </div>
        </div>
        <div class="pills-wrap" id="species">
            <div class="pills-label">Supported species</div>
            <div class="pills">
                <div class="pill"><div class="pill-dot"></div>Dogs</div>
                <div class="pill"><div class="pill-dot"></div>Cats</div>
                <div class="pill"><div class="pill-dot"></div>Birds</div>
                <div class="pill"><div class="pill-dot"></div>Fish</div>
                <div class="pill"><div class="pill-dot"></div>Chickens</div>
                <div class="pill"><div class="pill-dot"></div>Cattle</div>
                <div class="pill"><div class="pill-dot"></div>Horses</div>
                <div class="pill"><div class="pill-dot"></div>Goats</div>
                <div class="pill"><div class="pill-dot"></div>Sheep</div>
                <div class="pill"><div class="pill-dot"></div>Rabbits</div>
                <div class="pill"><div class="pill-dot"></div>Parrots</div>
                <div class="pill"><div class="pill-dot"></div>Reptiles</div>
                <div class="pill"><div class="pill-dot"></div>+ 38 more</div>
            </div>
        </div>
    </div>

    <!-- Feed Section -->
    <div class="feed-section">
        <div class="feed-inner">
            <div class="s-label">Live community</div>
            <div class="s-title">Real owners. Real stories.</div>
            <div class="s-sub">See what's happening right now inside the Animalia community.</div>
            <div class="posts">
                <div class="post">
                    <div class="post-top">
                        <div class="pav pav1">SA</div>
                        <div><div class="pn">Sara Ahmed</div><div class="pm">Golden Retriever owner · 2h ago</div></div>
                    </div>
                    <div class="pb">Max just turned 3 and his coat is absolutely glowing. The health tracker reminded me about his annual checkup — never missed one since joining.</div>
                    <div class="ptags"><span class="ptag tag-green">Dogs</span><span class="ptag tag-cyan">Health</span></div>
                    <div class="pf">
                        <span class="pa">24 likes</span><div class="pdot"></div>
                        <span class="pa">8 comments</span><div class="pdot"></div>
                        <span class="pa">Share</span>
                    </div>
                </div>
                <div class="post">
                    <div class="post-top">
                        <div class="pav pav2">KR</div>
                        <div><div class="pn">Khalid Rashid</div><div class="pm">Farm manager · 5h ago</div></div>
                    </div>
                    <div class="pb">Added 40 new hens to the farm this morning. The livestock tracker updated automatically after scanning the batch. Love how seamless this is.</div>
                    <div class="ptags"><span class="ptag tag-orange">Farms</span><span class="ptag tag-green">Poultry</span></div>
                    <div class="pf">
                        <span class="pa">41 likes</span><div class="pdot"></div>
                        <span class="pa">15 comments</span><div class="pdot"></div>
                        <span class="pa">Share</span>
                    </div>
                </div>
                <div class="post">
                    <div class="post-top">
                        <div class="pav pav3">LM</div>
                        <div><div class="pn">Lena Moris</div><div class="pm">African Grey owner · Yesterday</div></div>
                    </div>
                    <div class="pb">My parrot learned 5 new words this week. The bird community here has the best trainers — shoutout to everyone who helped with the enrichment routine.</div>
                    <div class="ptags"><span class="ptag tag-cyan">Birds</span><span class="ptag tag-green">Parrots</span></div>
                    <div class="pf">
                        <span class="pa">67 likes</span><div class="pdot"></div>
                        <span class="pa">22 comments</span><div class="pdot"></div>
                        <span class="pa">Share</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="cta-section">
        <div class="cta-inner">
            <div class="cta-chip">
                <div class="chip-dot"></div>
                <div class="chip-txt">Free forever for basic members</div>
            </div>
            <div class="cta-h2">Your animals deserve a real home online.</div>
            <div class="cta-p">Join 124,000 owners who track, share, and connect through Animalia. Set up your first animal profile in under 2 minutes.</div>
            <div class="cta-btns">
                <?php if (isLoggedIn()): ?>
                    <button class="cta-primary" onclick="location.href='<?= url('dashboard/animals/add.php') ?>'">Add an animal →</button>
                <?php else: ?>
                    <button class="cta-primary" onclick="location.href='<?= url('auth/register.php') ?>'">Create free account →</button>
                    <button class="cta-secondary" onclick="alert('Pricing page coming soon!')">See pricing</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
