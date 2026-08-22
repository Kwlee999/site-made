<?php
include '../database/config.php';
requireRole('admin');

$saved = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tasks'])) {
    foreach ($_POST['tasks'] as $uid => $t) {
        $t = in_array($t, $USER_TASKS, true) ? $t : 'anggota biasa';
        $u = (int) $uid;
        $up = mysqli_prepare($koneksi, "UPDATE users SET task = ? WHERE id = ?");
        mysqli_stmt_bind_param($up, 'si', $t, $u);
        mysqli_stmt_execute($up);
        mysqli_stmt_close($up);
    }
    $saved = true;
}

$members = mysqli_query($koneksi, "SELECT id, name, email, photo, task FROM users ORDER BY FIELD(task,'ketua','sekretaris','bendahara','dokumenter','anggota biasa'), name");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard & Multi-Section App</title>
    <link rel="stylesheet" href="../assets/db-admin.css">
    <link rel="stylesheet" href="../assets/account-nav.css">
</head>

<body>

    <!-- Vertical Left Sidebar[cite: 1] -->
    <aside class="sidebar">
        <div class="sidebar-header">AdminPanel</div>
        <ul class="sidebar-nav">
            <li><a href="#testimonials" class="active"><span>Testimonials</span></a></li>
            <li><a href="#blog"><span>Blog Posts</span></a></li>
            <li><a href="#members"><span>Anggota</span></a></li>
            <li><a href="#contact"><span>Contact</span></a></li>
        </ul>
    </aside>

    <!-- Top Account Navbar (same as user site) -->
    <nav class="admin-topbar">
        <div class="logo">DashboardUI</div>
        <ul class="nav-links">
            <?php include '../inc/account-nav.php'; ?>
        </ul>
    </nav>

    <!-- Main Viewport Content[cite: 1] -->
    <main class="main-content">

        <!-- Section 1: Infinite Testimonial Marquee[cite: 2] -->
        <section id="testimonials" class="fade-in">
            <h2 class="section-title">Client Feedback</h2>
            <div class="testimonial-marquee">
                <div class="marquee-track">

                    <!-- Card Item 1[cite: 2] -->
                    <div class="testimonial-card">
                        <div class="user-profile">
                            <img src="https://i.pravatar.cc/100?img=33" alt="Avatar" class="user-avatar">
                            <div class="user-details">
                                <h4>Eleanor Pena</h4>
                                <p>UI/UX Designer</p>
                            </div>
                        </div>
                        <p class="testimonial-text">"The dashboard integration made our workflow super efficient and intuitive!"</p>
                    </div>

                    <!-- Card Item 2[cite: 2] -->
                    <div class="testimonial-card">
                        <div class="user-profile">
                            <img src="https://i.pravatar.cc/100?img=12" alt="Avatar" class="user-avatar">
                            <div class="user-details">
                                <h4>Jerome Bell</h4>
                                <p>DevOps Lead</p>
                            </div>
                        </div>
                        <p class="testimonial-text">"Seamless scroll interactions and top-tier aesthetic match."</p>
                    </div>

                    <!-- Card Item 3[cite: 2] -->
                    <div class="testimonial-card">
                        <div class="user-profile">
                            <img src="https://i.pravatar.cc/100?img=47" alt="Avatar" class="user-avatar">
                            <div class="user-details">
                                <h4>Courtney Henry</h4>
                                <p>Product Manager</p>
                            </div>
                        </div>
                        <p class="testimonial-text">"The layout handles complex data visualization cleanly."</p>
                    </div>

                    <!-- Duplicated for Infinite Smooth Loop[cite: 2] -->
                    <div class="testimonial-card">
                        <div class="user-profile">
                            <img src="https://i.pravatar.cc/100?img=33" alt="Avatar" class="user-avatar">
                            <div class="user-details">
                                <h4>Eleanor Pena</h4>
                                <p>UI/UX Designer</p>
                            </div>
                        </div>
                        <p class="testimonial-text">"The dashboard integration made our workflow super efficient and intuitive!"</p>
                    </div>

                    <div class="testimonial-card">
                        <div class="user-profile">
                            <img src="https://i.pravatar.cc/100?img=12" alt="Avatar" class="user-avatar">
                            <div class="user-details">
                                <h4>Jerome Bell</h4>
                                <p>DevOps Lead</p>
                            </div>
                        </div>
                        <p class="testimonial-text">"Seamless scroll interactions and top-tier aesthetic match."</p>
                    </div>

                </div>
            </div>
        </section>

        <!-- Section 2: Blog Layout with Filtering -->
        <section id="blog" class="fade-in">
            <h2 class="section-title">Latest Blog Posts</h2>

            <!-- Filter Tags -->
            <div class="filter-container">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="design">Design</button>
                <button class="filter-btn" data-filter="tech">Tech</button>
                <button class="filter-btn" data-filter="business">Business</button>
            </div>

            <!-- Blog Grid -->
            <div class="blog-grid">
                <div class="blog-card" data-category="design" onclick="revealContact()">
                    <img src="https://picsum.photos/400/200?random=1" class="blog-img" alt="Blog Thumb">
                    <div class="blog-content">
                        <span class="blog-tag">Design</span>
                        <h3 class="blog-title">Modern Design Systems</h3>
                        <p class="blog-excerpt">Explore the foundational components of modern interface design...</p>
                    </div>
                </div>

                <div class="blog-card" data-category="tech" onclick="revealContact()">
                    <img src="https://picsum.photos/400/200?random=2" class="blog-img" alt="Blog Thumb">
                    <div class="blog-content">
                        <span class="blog-tag">Tech</span>
                        <h3 class="blog-title">Optimizing Web Performance</h3>
                        <p class="blog-excerpt">Actionable tips to speed up rendering times and optimize assets...</p>
                    </div>
                </div>

                <div class="blog-card" data-category="business" onclick="revealContact()">
                    <img src="https://picsum.photos/400/200?random=3" class="blog-img" alt="Blog Thumb">
                    <div class="blog-content">
                        <span class="blog-tag">Business</span>
                        <h3 class="blog-title">Scaling Digital Products</h3>
                        <p class="blog-excerpt">Strategies for growth and maintaining visual aesthetic at scale...</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 3: Split Contact Section (Shown on Blog Card Click) -->
        <section id="contact" class="contact-section fade-in">
            <h2 class="section-title">Get In Touch</h2>
            <div class="split-layout">

                <!-- Contact Form -->
                <form class="contact-form" onsubmit="event.preventDefault();">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" placeholder="Your name">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" placeholder="Your email">
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" rows="4" placeholder="Your message..."></textarea>
                    </div>
                    <button type="submit" class="btn-submit">Send Message</button>
                </form>

                <!-- Contact Details -->
                <div class="contact-details">
                    <div class="detail-item">
                        <h4>Email</h4>
                        <p>support@dashboard.ui</p>
                    </div>
                    <div class="detail-item">
                        <h4>Phone</h4>
                        <p>+1 (555) 019-2834</p>
                    </div>
                    <div class="detail-item">
                        <h4>Address</h4>
                        <p>100 Innovation Way, Suite 400<br>Tech City, TC 90210</p>
                    </div>
                    <div class="detail-item">
                        <h4>Working Hours</h4>
                        <p>Mon - Fri: 9:00 AM - 6:00 PM EST</p>
                    </div>
                </div>

            </div>
        </section>

        <!-- Section 4: Member Task Assignment (Admin only) -->
        <section id="members" class="fade-in">
            <h2 class="section-title">Manajemen Tugas Anggota</h2>

            <?php if ($saved): ?>
                <div class="auth-success">Tugas anggota berhasil disimpan.</div>
            <?php endif; ?>

            <form class="members-form" method="POST" action="">
                <div class="members-list">
                    <?php while ($m = mysqli_fetch_assoc($members)): ?>
                        <div class="member-row">
                            <div class="member-photo">
                                <?php if ($m['photo']): ?>
                                    <img src="../user/uploads/<?php echo htmlspecialchars($m['photo']); ?>" alt="Foto">
                                <?php else: ?>
                                    <?php
                                        $mi = '';
                                        foreach (explode(' ', trim($m['name'])) as $p) { $mi .= mb_strtoupper(mb_substr($p, 0, 1)); }
                                        echo htmlspecialchars(substr($mi, 0, 2));
                                    ?>
                                <?php endif; ?>
                            </div>
                            <div class="member-info">
                                <div class="member-name"><?php echo htmlspecialchars($m['name']); ?></div>
                                <div class="member-email"><?php echo htmlspecialchars($m['email']); ?></div>
                            </div>
                            <select class="member-task" name="tasks[<?php echo (int) $m['id']; ?>]">
                                <?php foreach ($USER_TASKS as $t): ?>
                                    <option value="<?php echo $t; ?>" <?php echo $m['task'] === $t ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars(taskLabel($t)); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endwhile; ?>
                </div>
                <button type="submit" class="btn-submit">Simpan Tugas</button>
            </form>
        </section>

    </main>

    <script>
        // 1. Scroll-triggered Animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1
        });

        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

        // 2. Category Filter Tags Logic
        const filterButtons = document.querySelectorAll('.filter-btn');
        const blogCards = document.querySelectorAll('.blog-card');

        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');
                blogCards.forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // 3. Blog Card Click Handler to Reveal Split Contact Section
        function revealContact() {
            const contactSec = document.getElementById('contact');
            contactSec.classList.add('active');
            contactSec.scrollIntoView({
                behavior: 'smooth'
            });
        }
    </script>
</body>

</html>