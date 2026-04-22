<?php $__env->startSection('content'); ?>
<div class="site-shell">

    
    <header class="topbar">
        <div class="container nav-wrap">
            <div class="brand">
                <div class="brand-logo">
                    <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="20" cy="20" r="20" fill="#d4a72c"/>
                        <path d="M8 24l6-10h12l6 10H8z" fill="#111" opacity=".9"/>
                        <circle cx="14" cy="26" r="2.5" fill="#111"/>
                        <circle cx="26" cy="26" r="2.5" fill="#111"/>
                        <path d="M20 14v-4M16 14l-2-3M24 14l2-3" stroke="#111" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <div class="brand-title">Hello Transport</div>
                    <div class="brand-sub">Freight & Logistics</div>
                </div>
            </div>
            <nav class="nav-links">
                <a href="#about">About</a>
                <a href="#services">Services</a>
                <a href="#process">Process</a>
                <a href="#contact">Contact</a>
            </nav>
            <div class="nav-actions">
                <button class="btn btn-outline" data-modal-target="login">Login</button>
                <button class="btn btn-gold" data-modal-target="signup">Sign Up</button>
            </div>
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
        <div class="mobile-nav" id="mobile-nav">
            <a href="#about">About</a>
            <a href="#services">Services</a>
            <a href="#process">Process</a>
            <a href="#contact">Contact</a>
            <div class="mobile-nav-actions">
                <button class="btn btn-outline" data-modal-target="login">Login</button>
                <button class="btn btn-gold" data-modal-target="signup">Sign Up</button>
            </div>
        </div>
    </header>

    <main>

        
        <section class="hero">
            <div class="hero-bg-overlay"></div>
            <div class="container hero-inner">
                <div class="hero-content">
                    <span class="eyebrow">Trusted Freight Solutions</span>
                    <h1>Transport Anything,<br><span class="gold-text">From Anywhere.</span></h1>
                    <p class="hero-copy">
                        Connect with verified carriers, dispatchers, and brokers on one platform.
                        Streamline your freight operations and move loads faster with zero friction.
                    </p>
                    <div class="hero-actions">
                        <button class="btn btn-gold btn-lg" data-modal-target="signup">Get Started</button>
                        <button class="btn btn-outline btn-lg" data-modal-target="login">Access Portal</button>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="about-section" id="about">
            <div class="container about-grid">
                <div class="about-img-wrap">
                    <div class="about-img-placeholder">
                        <div class="img-icon">🚛</div>
                        <span>Fleet Operations</span>
                    </div>
                </div>
                <div class="about-content">
                    <span class="eyebrow">A Company Built for Freight</span>
                    <h2>Reliable. Scalable.<br>Always Moving.</h2>
                    <div class="about-block">
                        <h4>Our Approach</h4>
                        <p>We connect shippers, carriers, and dispatchers through a single intelligent platform — cutting out the back-and-forth and getting loads moving faster.</p>
                    </div>
                    <div class="about-block">
                        <h4>Our Goal</h4>
                        <p>To make freight logistics transparent, efficient, and accessible for every business — from independent owner-operators to large fleets.</p>
                    </div>
                    <div class="about-block">
                        <h4>Our Mission</h4>
                        <ul class="mission-list">
                            <li>Eliminate unnecessary load delays</li>
                            <li>Provide real-time shipment visibility</li>
                            <li>Simplify carrier onboarding</li>
                        </ul>
                    </div>
                    <button class="btn btn-gold" data-modal-target="signup">Join the Platform</button>
                </div>
            </div>
        </section>

        
        <section class="stats-section">
            <div class="container stats-grid">
                <div class="about-img-wrap stats-img-wrap">
                    <div class="about-img-placeholder dark">
                        <div class="img-icon">📊</div>
                        <span>Logistics Intelligence</span>
                    </div>
                </div>
                <div class="stats-content">
                    <span class="eyebrow">Trusted Logistics & Transportation</span>
                    <h2>Reliable Freight Solutions at Scale.</h2>
                    <p class="stats-desc">Our platform handles thousands of loads monthly, connecting verified carriers with shippers who need dependable, on-time delivery.</p>
                    <ul class="stats-checklist">
                        <li>Nationwide carrier network</li>
                        <li>Real-time load tracking</li>
                        <li>Instant rate confirmation</li>
                    </ul>
                    <div class="stats-numbers">
                        <div class="stat-box">
                            <span class="stat-num" data-target="150">0</span><span class="stat-suffix">+</span>
                            <span class="stat-label">Active Carriers</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-num" data-target="5000">0</span><span class="stat-suffix">+</span>
                            <span class="stat-label">Loads Dispatched</span>
                        </div>
                    </div>
                    <button class="btn btn-gold" data-modal-target="signup">Start Today</button>
                </div>
            </div>
        </section>

        
        <section class="services-section" id="services">
            <div class="container">
                <div class="section-head centered">
                    <span class="eyebrow">What We Do</span>
                    <h2>End-to-End Freight Services</h2>
                    <p>From dry van to heavy haul, we cover every lane and load type your business needs.</p>
                </div>
                <div class="services-grid">
                    <div class="service-card">
                        <div class="service-icon">🚚</div>
                        <h3>Auto Transport</h3>
                        <p>Safe, insured vehicle transport across all 48 states with real-time tracking and carrier verification.</p>
                    </div>
                    <div class="service-card">
                        <div class="service-icon">🏗️</div>
                        <h3>Heavy Equipment Transport</h3>
                        <p>Specialized flatbed and lowboy solutions for oversized loads, construction equipment, and machinery.</p>
                    </div>
                    <div class="service-card">
                        <div class="service-icon">📦</div>
                        <h3>Freight Transportation</h3>
                        <p>Full truckload and LTL freight services with competitive rates and reliable on-time delivery.</p>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="process-section" id="process">
            <div class="container process-inner">
                <div class="process-left">
                    <span class="eyebrow">Our Logistics Process</span>
                    <h2>Simple Steps to Move Your Freight.</h2>
                    <p>Our streamlined process gets your load from quote to delivery without the usual headaches.</p>
                    <div class="process-steps">
                        <div class="process-step">
                            <div class="step-icon">📋</div>
                            <div>
                                <h4>Submit Request</h4>
                                <p>Enter your load details, pickup and delivery locations, and preferred timeline.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="step-icon">🔍</div>
                            <div>
                                <h4>Carrier Matching</h4>
                                <p>We match your load with verified, insured carriers in your lane.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="step-icon">✅</div>
                            <div>
                                <h4>Confirm & Dispatch</h4>
                                <p>Review the rate, confirm the booking, and your load is dispatched immediately.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="process-right">
                    <div class="process-img-placeholder">
                        <div class="img-icon">🏭</div>
                        <span>Warehouse & Dispatch</span>
                    </div>
                    <div class="process-mini-stats">
                        <div class="mini-stat">
                            <span class="stat-num" data-target="150">0</span><span>+</span>
                            <span>Satisfied Customers</span>
                        </div>
                        <div class="mini-stat">
                            <span class="stat-num" data-target="5000">0</span><span>+</span>
                            <span>Trucks Available</span>
                        </div>
                        <div class="mini-stat">
                            <span class="stat-num" data-target="125">0</span><span>+</span>
                            <span>Ton Capacity</span>
                        </div>
                        <div class="mini-stat">
                            <span class="stat-num" data-target="100">0</span><span>+</span>
                            <span>Successful Deliveries</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="cta-section" id="contact">
            <div class="cta-bg-overlay"></div>
            <div class="container cta-inner">
                <span class="eyebrow">Ready to Move?</span>
                <h2>Need Expert Assistance With Your Shipment?</h2>
                <p>Create your account today and get connected with the right carriers for your freight needs.</p>
                <div class="cta-actions">
                    <button class="btn btn-gold btn-lg" data-modal-target="signup">Get Started</button>
                    <button class="btn btn-outline btn-lg" data-modal-target="login">Login to Portal</button>
                </div>
            </div>
        </section>

    </main>

    
    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <div class="brand">
                    <div class="brand-logo small">
                        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="20" cy="20" r="20" fill="#d4a72c"/>
                            <path d="M8 24l6-10h12l6 10H8z" fill="#111" opacity=".9"/>
                            <circle cx="14" cy="26" r="2.5" fill="#111"/>
                            <circle cx="26" cy="26" r="2.5" fill="#111"/>
                        </svg>
                    </div>
                    <div>
                        <div class="brand-title">Hello Transport</div>
                        <div class="brand-sub">Freight & Logistics</div>
                    </div>
                </div>
                <p class="footer-tagline">Connecting shippers, carriers, and dispatchers on one reliable platform.</p>
                <div class="footer-social">
                    <a href="#" aria-label="Facebook" class="social-btn">f</a>
                    <a href="#" aria-label="Twitter" class="social-btn">𝕏</a>
                    <a href="#" aria-label="LinkedIn" class="social-btn">in</a>
                </div>
            </div>
            <div class="footer-col">
                <h5>Services</h5>
                <ul>
                    <li><a href="#services">Auto Transport</a></li>
                    <li><a href="#services">Heavy Equipment</a></li>
                    <li><a href="#services">Freight Transport</a></li>
                    <li><a href="#services">Dispatch Services</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>Useful Links</h5>
                <ul>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#process">Our Process</a></li>
                    <li><a href="#" data-modal-target="signup">Register</a></li>
                    <li><a href="#" data-modal-target="login">Login</a></li>
                </ul>
            </div>
        </div>
        <div class="container footer-bottom">
            <span>© <?php echo e(now()->year); ?> Hello Transport. All rights reserved.</span>
            <button class="btn btn-gold btn-sm" data-modal-target="signup">Sign Up</button>
        </div>
    </footer>
</div>


<?php if(session('success')): ?>
    <div class="flash flash-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="flash flash-error"><?php echo e(session('error')); ?></div>
<?php endif; ?>
<?php if(session('warning')): ?>
    <div class="flash flash-error"><?php echo e(session('warning')); ?></div>
<?php endif; ?>


<div class="modal" id="signup-modal" aria-hidden="true">
    <div class="modal-backdrop" data-modal-close></div>
    <div class="modal-dialog modal-wide">
        <button class="modal-close" type="button" data-modal-close>×</button>
        <div class="modal-header center">
            <div class="modal-brand-mark">HT</div>
            <h2>Create Your Account</h2>
            <p>Join the Hello Transport platform. Email verification and profile completion happen inside the portal.</p>
        </div>
        <form method="POST" action="<?php echo e(route('bridge.signup')); ?>" class="auth-grid-form">
            <?php echo csrf_field(); ?>
            <div class="form-grid three-col">
                <label class="field">
                    <span>User Type</span>
                    <select name="User_Type" required>
                        <option value="Broker" <?php if(old('User_Type') === 'Broker'): echo 'selected'; endif; ?>>Sales Agent</option>
                        <option value="Carrier" <?php if(old('User_Type') === 'Carrier'): echo 'selected'; endif; ?>>Carrier</option>
                        <option value="Broker_Dispatcher" <?php if(old('User_Type') === 'Broker_Dispatcher'): echo 'selected'; endif; ?>>Dispatcher</option>
                    </select>
                    <?php $__errorArgs = ['User_Type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="field">
                    <span>Full Name</span>
                    <input type="text" name="name" value="<?php echo e(old('name')); ?>" placeholder="Your full name" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="field">
                    <span>Country</span>
                    <select name="Company_Country" id="company-country" required>
                        <option value="Other" <?php if(old('Company_Country') === 'Other'): echo 'selected'; endif; ?>>Other</option>
                    </select>
                    <?php $__errorArgs = ['Company_Country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="field">
                    <span>State ID / ID Card Number</span>
                    <input type="text" name="Company_Name" value="<?php echo e(old('Company_Name')); ?>" placeholder="State ID" required>
                    <?php $__errorArgs = ['Company_Name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="field other-country-field <?php echo e(old('Company_Country') === 'Other' ? '' : 'hidden'); ?>">
                    <span>Enter Your Country</span>
                    <input type="text" name="Other_Country" value="<?php echo e(old('Other_Country')); ?>" placeholder="Country name">
                    <?php $__errorArgs = ['Other_Country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="field">
                    <span>Email Address</span>
                    <input type="email" name="Company_Email" value="<?php echo e(old('Company_Email')); ?>" placeholder="you@example.com" required>
                    <?php $__errorArgs = ['Company_Email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="field">
                    <span>Address</span>
                    <input type="text" name="Company_Address" value="<?php echo e(old('Company_Address')); ?>" placeholder="Street address" required>
                    <?php $__errorArgs = ['Company_Address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="field">
                    <span>Phone Number</span>
                    <input type="text" name="Contact_Phone" value="<?php echo e(old('Contact_Phone')); ?>" placeholder="+1 (555) 000-0000" required>
                    <?php $__errorArgs = ['Contact_Phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="field">
                    <span>Password</span>
                    <input type="password" name="Company_Password" placeholder="Min. 8 characters" required>
                    <?php $__errorArgs = ['Company_Password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="field">
                    <span>Confirm Password</span>
                    <input type="password" name="password_confirmation" placeholder="Repeat password" required>
                    <?php $__errorArgs = ['password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
            </div>
            <label class="check-row">
                <input type="checkbox" name="terms" value="1" <?php echo e(old('terms') ? 'checked' : ''); ?>>
                <span>I accept the terms and conditions</span>
            </label>
            <?php $__errorArgs = ['terms'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="form-error"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <div class="form-actions between">
                <button class="btn btn-gold" type="submit">Create Account</button>
                <button class="btn btn-ghost" type="button" data-modal-target="login">Already have an account?</button>
            </div>
        </form>
    </div>
</div>


<div class="modal" id="login-modal" aria-hidden="true">
    <div class="modal-backdrop" data-modal-close></div>
    <div class="modal-dialog">
        <button class="modal-close" type="button" data-modal-close>×</button>
        <div class="modal-header center">
            <div class="modal-brand-mark">HT</div>
            <h2>Welcome Back</h2>
            <p>Log in and go straight into your portal — no second login screen.</p>
        </div>
        <?php if(session('login_error')): ?>
            <div class="form-error-box"><?php echo e(session('login_error')); ?></div>
        <?php endif; ?>
        <form method="POST" action="<?php echo e(route('bridge.login')); ?>" class="auth-grid-form">
            <?php echo csrf_field(); ?>
            <div class="form-grid">
                <label class="field">
                    <span>Email Address</span>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="you@example.com" required>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="field">
                    <span>Password</span>
                    <input type="password" name="password" placeholder="Your password" required>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <input type="hidden" name="destination" value="daydispatch">
            </div>
            <div class="form-actions between">
                <button class="btn btn-gold" type="submit">Login</button>
                <button class="btn btn-ghost" type="button" data-modal-target="signup">Create account</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\bridge-site\resources\views/landing.blade.php ENDPATH**/ ?>