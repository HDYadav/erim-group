@extends('front.layouts.app')

@section('title', 'Erim Group')

@section('content')

<main>

    <section class="hero">
        <div class="container-fluid h-100">
            <div class="row h-100">

                <div id="carouselExampleCaptions" class="carousel carousel-fade hero-carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="container position-relative h-100">
                                <div class="carousel-caption d-flex flex-column justify-content-center">
                                    <!-- <small class="small-title">Empowering Risk Transfer Across Continents  </small>

                                    <h1>ERIM Group <span class="text-warning">Global </span> Reinsurance Solutions</h1>  -->

                                    <small class="small-title"> ERIM Group Global Reinsurance Solutions </small>

                                    <h1>Empowering <span class="text-warning">Risk Transfer Across Continents </span> </h1>


                                </div>
                            </div>

                            <div class="carousel-image-wrap">
                                <img src="{{ asset('assets/images/slide/christina-wocintechchat-com-NDoVgcS_lZM-unsplash.jpg') }}" class="img-fluid carousel-image" alt="">
                            </div>
                        </div>


                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="about section-padding" id="section_2">
        <div class="container">
            <div class="row">

                <div class="col-lg-6 col-12 mb-5 mb-lg-0">
                    <div class="about-image-wrap h-100">
                        <img src="{{ asset('assets/images/peter-jones-WZROBIlY8Rg-unsplash.jpg') }}" class="img-fluid about-image" alt="">

                        <div class="about-image-info">
                            <h4 class="text-white">Pankaj Chauhan </h4>

                            <p class="text-white mb-0">CEO & Managing Director </p>
                            <p>
                                ERIM Group
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-12 d-flex flex-column">
                    <div class="about-thumb bg-white shadow-lg">

                        <div class="about-info">


                            <h5 class="mb-3">About</h5>

                            <p>ERIM Group is a new-age reinsurance broking company, licensed by the Financial Services Commission (FSC) of Mauritius, with a strong presence in both Mauritius and a representative office in UAE. We are strategically positioned to serve some of the most dynamic and fast-growing insurance markets, with a core focus on South Asia, Southeast Asia, Africa, the Middle East, and Latin America. As the reinsurance arm of Epoch Group, ERIM Group brings together global standards, regional expertise, and a deep understanding of local risk landscapes to deliver innovative, reliable, and tailored reinsurance solutions.</p>

                            <p>
                                Our core strength lies in facultative (FAC) reinsurance placements, where we provide precise, client-specific solutions to address unique and complex risks. Over the years, our team has successfully structured and executed reinsurance programs for a wide range of high-value infrastructure, construction, and erection projects. Leveraging strong relationships with leading global reinsurers, we ensure capacity, competitive terms, and timely execution for our clients. ERIM Group is built on the principles of technical rigor, responsiveness, and trust, making us a dependable partner for insurers, MGAs, and risk carriers seeking to optimize their reinsurance strategies in emerging markets.

                            </p>


                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>




    <section class="ceo section-padding pb-0" id="section_3" style="width: 100%;">
        <div class="row m-0"> <!-- Removed 'container' and added full-width row -->
            <div class="col-12 text-center mx-auto mb-5">
                <small class="small-title">CEO Insight</small>
                <h2>CEO's Message – ERIM Group</h2>
            </div>

            <div class="col-12 px-5"> <!-- Made full width and added padding manually -->
                <nav>
                    <div class="nav nav-tabs flex-column align-items-baseline" id="nav-tab" role="tablist">
                        <button class="nav-link active" id="nav-business-tab" data-bs-toggle="tab"
                            data-bs-target="#nav-business" type="button" role="tab" aria-controls="nav-business"
                            aria-selected="true">
                            <h3>CEO's Message – ERIM Group</h3>

                            <p>When we began our journey with Epoch Insurance Brokers, the goal was never just to build a business—it was to build trust. Over the years, we’ve been fortunate to earn that trust from clients, carriers, and partners across industries. ERIM Group, as the reinsurance arm of Epoch, represents a natural evolution of that journey—an opportunity to carry forward the same values and commitment, now with a truly global outlook.</p>

                            <p>With ERIM, our focus is not to be the biggest or the boldest in the industry. Instead, our ambition is far more personal: to be a dependable and worthy partner to our clients—wherever they are. Whether it’s in the bustling markets of South Asia, the fast-evolving economies of Africa, the complex regulatory environments of the Middle East, or the diverse risk landscapes of Latin America, we bring deep regional insight combined with strong relationships with leading global reinsurers. Our strength lies in solving complex problems—especially in facultative reinsurance—and doing it with clarity, consistency, and care.</p>

                            <span>I firmly believe that success in reinsurance isn’t measured in transactions, but in the resilience and confidence we help our clients build. At ERIM Group, we’re not here to chase titles—we’re here to stand beside you in every risk, every opportunity, and every market you step into.</span>

                            <div class="text-end mt-4">
                                <h5 class="mb-2">Warm regards,</h5>
                                <p class="mb-0">Pankaj Chauhan</p>
                                <p class="mb-0">CEO & Managing Director</p>
                                <p>ERIM Group</p>
                            </div>
                        </button>
                    </div>
                </nav>
            </div>
        </div>
    </section>


    <section class="services section-padding pb-0" id="section_4" style="width: 100%;">
        <div class="row m-0"> <!-- Removed 'container' and added full-width row -->
            <div class="col-12 text-center mx-auto mb-5">
                <small class="small-title">Reinsurance Services</small>
                <h2>Our Reinsurance Services</h2>
            </div>

            <div class="col-12 px-5"> <!-- Made full width and added padding manually -->

                <div class="nav nav-tabs flex-column align-items-baseline" id="nav-tab" role="tablist">
                    <button class="nav-link active" id="nav-business-tab" data-bs-toggle="tab"
                        data-bs-target="#nav-business" type="button" role="tab" aria-controls="nav-business"
                        aria-selected="true">


                        <p>At ERIM Group, we believe reinsurance isn’t just about capital protection—it's about building confidence, enabling growth, and standing ready when it matters most. Our suite of services is designed to support insurers and managing general agents across emerging and established markets, with an approach that is hands-on, responsive, and grounded in technical expertise.
                        </p>
                        <h3>Facultative Reinsurance</h3>

                        <p>Every insurer faces moments when the risk is too large, too complex, or simply too different for the standard approach. That’s where our facultative reinsurance expertise comes in. Whether it's a mega construction project, an energy installation, a large industrial facility, or a sensitive liability exposure, we act quickly and decisively. Our strength lies in securing quality capacity from trusted global reinsurers, even under tight timelines. You’ll find us agile, accessible, and deeply committed to getting the placement right—every time.
                        </p>
                        <h3>Treaty Reinsurance </h3>
                        <span>We work closely with our clients to understand the shape and structure of their risk portfolios, designing treaty solutions that enhance stability and scalability. Whether you need proportional or non-proportional cover, our team structures treaty programs tailored to your underwriting appetite, claims history, and capital strategy. From working with regional insurers to multinational carriers, we help optimize risk transfer mechanisms and deliver capital relief in a manner aligned with your long-term goals.
                        </span>


                        <h3>Claims Advocacy</h3>
                        <span>When a loss happens, timing and trust matter. That’s why we see claims not as the end of the process—but the most important moment of truth. At ERIM Group, we stay by your side throughout the entire claims journey, helping you navigate documentation, settlement discussions, and re/insurer engagement. Our role is to ensure your claim is not only paid—but paid promptly, fairly, and with the least possible disruption to your business. We're your advocate, not just your broker. </span>


                        <h3>Advisory & Analytics </h3>
                        <span>In an increasingly data-driven world, we provide more than placement—we provide perspective. Our advisory services offer actionable insights across portfolio performance, risk modeling, technical pricing, and stress testing. Whether you're entering a new market, launching a product, or preparing for regulatory reviews, our analytical tools and strategic counsel help guide smart, confident decisions. With ERIM, you gain a reinsurance partner who sees beyond the numbers and helps you navigate the bigger picture. </span>




                    </button>

                    </nav>
                </div>
            </div>
    </section>



    <section class="projects section-padding" id="section_5">
        <div class="container">
            <div class="row">

                <div class="col-lg-10 col-12 mb-5">
                    <h2 class="mb-3">What We Deliver Beyond Placement</h2>

                    <p>At ERIM Group, we see ourselves not just as brokers, but as long-term partners invested in your success. From risk evaluation to claims resolution, our team is with you every step of the way—bringing clarity, expertise, and unwavering support.</p>

                    <p>Here's how we help you navigate the complexities of reinsurance with confidence:</p>
                </div>

                <div class="col-lg-6 col-12 mb-5">
                    <img src="{{ asset('assets/images/risk_managment.jpg') }}" class="img-fluid projects-image" alt="">

                    <h2 class="mt-3 mb-1">Risk Assessment & Advisory </h2>

                    <p>Every risk is unique, and so is our approach to understanding it. We begin by working closely with you to conduct a deep-dive assessment of your exposures—whether it’s a major infrastructure project, liability program, or specialty coverage need. Our team brings a blend of technical rigor and industry insight to help you design effective, efficient coverage structures that truly reflect the realities on the ground. We're not here to sell off-the-shelf solutions—we're here to co-create the right strategy for your risk.
                    </p>

                </div>

                <div class="col-lg-6 col-12 mb-5">


                    <img src="{{ asset('assets/images/placement.jpg') }}"
                        class="img-fluid projects-image"
                        alt="Placement Negotiation"
                        style="height: 420px; width: 100%; object-fit: cover;">


                    <h2 class="mt-3 mb-1">Placement & Negotiation </h2>

                    <p>Once we understand your needs, we leverage our strong global network of reinsurers to secure the right coverage at the right price. Our placement process is proactive and collaborative—we don’t just pass your submission along; we advocate for it. Drawing on our established relationships with top-tier reinsurers, we negotiate favorable terms, maximize capacity, and ensure your risks are understood and priced fairly. We bring transparency and responsiveness to every stage of the negotiation.
                    </p>


                </div>




                <div class="col-lg-6 col-12 mb-5">
                    <img src="{{ asset('assets/images/claim.jpg') }}" class="img-fluid projects-image" alt="">

                    <h2 class="mt-3 mb-1">Claims Advocacy</h2>

                    <p>When a loss happens, timing and trust matter. That’s why we see claims not as the end of the process—but the most important moment of truth. At ERIM Group, we stay by your side throughout the entire claims journey, helping you navigate documentation, settlement discussions, and re/insurer engagement. Our role is to ensure your claim is not only paid—but paid promptly, fairly, and with the least possible disruption to your business. We're your advocate, not just your broker. </p>

                </div>

                <div class="col-lg-6 col-12 mb-5">


                    <img src="{{ asset('assets/images/marketing.jpg') }}"
                        class="img-fluid projects-image"
                        alt="Market Insights"
                        style="height: 420px; width: 100%; object-fit: cover;">


                    <h2 class="mt-3 mb-1">Market Insights & Intelligence </h2>

                    <p>Staying ahead in today’s insurance landscape means staying informed. We keep you updated with timely insights on regional market trends, regulatory shifts, pricing fluctuations, and capacity movements. Whether you're expanding into a new territory, launching a new product, or responding to global events, our intelligence helps you anticipate change and adapt your reinsurance strategy accordingly. </p>

                </div>




            </div>
        </div>
    </section>


    <section class="projects " id="section_6">
        <div class="container">
            <div class="row">

                <div class="col-lg-10 col-12 mb-5">
                    <h2 class="mb-3">Why Choose ERIM Group?</h2>

                    <p>Choosing the right reinsurance partner is about more than capacity and coverage—it's about finding a team that listens, understands your challenges, and stands with you through every cycle of the business. At ERIM Group, we are not here to be just another broker; we're here to be your trusted ally in navigating risk, expansion, and resilience.
                    </p>


                </div>

                <div class="col-lg-6 col-12 mb-5">
                    <!-- <img src="{{ asset('assets/images/risk_managment.jpg') }}" class="img-fluid projects-image" alt=""> -->

                    <h2 class="mt-3 mb-1">Client-First Philosophy </h2>

                    <p>At the heart of ERIM Group is a simple belief: you come first. We take time to understand your business, your ambitions, and your risk appetite before crafting any solution. Our advice is always independent, transparent, and shaped by what’s best for your long-term success—not just what fits the market. We measure our value not by placements closed, but by the relationships we build and the trust we earn.
                    </p>

                </div>

                <div class="col-lg-6 col-12 mb-5">


                    <!-- <img src="{{ asset('assets/images/placement.jpg') }}"
                        class="img-fluid projects-image"
                        alt="Placement Negotiation"
                        style="height: 420px; width: 100%; object-fit: cover;"> -->


                    <h2 class="mt-3 mb-1">Expertise Across Markets </h2>

                    <p>Operating across South Asia to South East Asia, entire Africa, the Middle East, and Latin America, we bring deep regional knowledge combined with a global mindset. We understand that risk isn’t the same everywhere—so neither are our solutions. Our teams are immersed in local regulatory environments, market trends, and cultural nuances, allowing us to bring you context-driven advice and structures that work where you operate
                    </p>


                </div>




                <div class="col-lg-6 col-12 mb-5">


                    <h2 class="mt-3 mb-1">Trusted Global Relationships </h2>

                    <p>Our ability to deliver for clients rests on the strength of the relationships we’ve built with leading global reinsurers. These aren’t just names on a panel—they are partners who know our standards and trust our placements. This gives our clients access to consistent capacity, competitive terms, and most importantly, responsive claims support when it matters most. At ERIM, we don’t just find you capacity—we bring you peace of mind.
                    </p>

                </div>

                <div class="col-lg-6 col-12 mb-5">

                    <h2 class="mt-3 mb-1">Professional Excellence </h2>

                    <p>Behind every ERIM placement is a team of passionate professionals with backgrounds in underwriting, actuarial science, broking, and risk advisory. Our multi-disciplinary expertise ensures every deal is assessed with rigor, structured with creativity, and executed with precision. Whether it’s a complex facultative risk or a nuanced treaty program, we bring the highest standards of professionalism and diligence to every transaction.
                    </p>

                </div>




            </div>
        </div>
    </section>



    <section class="projects " id="section_7">
        <div class="container">
            <div class="row">

                <div class="col-lg-10 col-12 mb-5">
                    <h2 class="mb-3">Our Focus</h2>

                    <p>At ERIM Group, we understand that every risk has its own story—shaped by the region, the project, and the people behind it. Our core focus lies in facultative reinsurance, where precision matters most. We specialize in structuring and placing tailored solutions for individual risks that are complex, high-value, or outside the scope of standard treaties. Backed by strong relationships with leading global reinsurers, we ensure our clients have access to responsive support, competitive terms, and the flexibility they need to grow.
                    </p>
                    <p> Here’s how we help our clients manage some of their most critical exposures: </p>


                </div>

                <div class="col-lg-6 col-12 mb-5">
                    <!-- <img src="{{ asset('assets/images/risk_managment.jpg') }}" class="img-fluid projects-image" alt=""> -->

                    <h2 class="mt-3 mb-1">Engineering Risks </h2>

                    <p>From massive energy plants to industrial manufacturing units and power distribution networks, our team has deep experience in engineering-related placements. We provide reinsurance solutions for operational and construction-phase exposures across energy, power, petrochemical, and industrial assets—working closely with clients to ensure technical and financial robustness.

                    </p>

                </div>

                <div class="col-lg-6 col-12 mb-5">


                    <!-- <img src="{{ asset('assets/images/placement.jpg') }}"
                        class="img-fluid projects-image"
                        alt="Placement Negotiation"
                        style="height: 420px; width: 100%; object-fit: cover;"> -->


                    <h2 class="mt-3 mb-1">Construction Risks
                    </h2>

                    <p>Whether it’s a high-speed railway, an international airport, or a multi-billion-dollar civil infrastructure venture, large construction projects carry intricate risks. ERIM Group works with project owners, contractors, and primary insurers to craft tailored facultative placements that protect against both expected and emerging exposures—onshore or offshore, above or below ground.

                    </p>


                </div>




                <div class="col-lg-6 col-12 mb-5">


                    <h2 class="mt-3 mb-1">Renewable Energy Risks
                    </h2>

                    <p>As the world transitions to cleaner energy, the risks are evolving just as quickly. ERIM Group supports solar farms, wind parks, battery storage, and hybrid renewable systems with tailored facultative placements that address both construction and operational phases. We work closely with developers, financiers, and insurers to ensure comprehensive coverage for these future-focused assets.

                    </p>

                </div>

                <div class="col-lg-6 col-12 mb-5">

                    <h2 class="mt-3 mb-1">Liability Lines </h2>

                    <p>We help manage a wide spectrum of liability risks—from general third-party exposures to professional indemnity, directors' and officers' (D&O) liability, product liability, and more. Our focus is on ensuring the right coverage is in place, especially for businesses operating in jurisdictions with complex regulatory and legal frameworks.
                    </p>

                </div>




                <div class="col-lg-6 col-12 mb-5">
                    <h2 class="mt-3 mb-1">Surety & Bonds </h2>
                    <p>We support the placement of surety solutions such as contract bonds, performance guarantees, bid bonds, and financial guarantees. These are vital tools for clients involved in large-scale public and private sector contracts—especially in infrastructure, construction, and energy sectors—where surety is as important as insurance.
                    </p>
                </div>

                <div class="col-lg-6 col-12 mb-5">

                    <h2 class="mt-3 mb-1">Marine Cargo & Hull </h2>

                    <p>Global trade relies on reliable marine insurance—and that’s where we come in. ERIM Group provides reinsurance solutions for both cargo and hull exposures, covering transit by sea, air, or land. From containerized shipments to bulk carriers and specialized vessels, we work with underwriters and reinsurers to craft protections that ensure safe passage and timely claims service.
                    </p>

                </div>


                <div class="col-lg-6 col-12 mb-5">
                    <h2 class="mt-3 mb-1">Trade Credit Insurance </h2>
                    <p>In an increasingly uncertain global economy, protecting receivables is critical. ERIM Group helps clients manage counterparty risk through structured trade credit reinsurance. Whether it’s political instability, protracted default, or insolvency, we work with reinsurers to secure programs that protect your balance sheet while enabling safe commercial growth.

                    </p>
                </div>

                <div class="col-lg-6 col-12 mb-5">

                    <h2 class="mt-3 mb-1">Aviation Risks
                    </h2>

                    <p>The aviation sector demands precision, speed, and deep expertise. We provide facultative reinsurance for airline hull, liability, ground operations, and aerospace manufacturing risks. Whether you're a regional carrier or a cargo operator, our aviation solutions are crafted with the same rigor and responsiveness that the industry itself demands.

                    </p>

                </div>
            </div>
        </div>
    </section>

    <section class="projects " id="section_8">
        <div class="container">
            <div class="row">

                <div class="col-lg-12 col-12 mb-5">
                    <h2 class="mb-3">Partner with ERIM Group</h2>

                    <p>In a world where risk is evolving faster than ever, having the right reinsurance partner can make all the difference—not just in protecting your balance sheet, but in empowering your long-term vision.
                    </p>

                    <p>Whether you're an insurer navigating complex underwriting exposures, a corporate managing large-scale infrastructure or liability programs, or a public sector entity working to safeguard national assets, <strong> ERIM Group is here to stand beside you</strong>. We bring a deep understanding of local markets and global standards, blending technical excellence with a human approach to every engagement.
                    </p>

                    <p>
                        At ERIM, we don’t believe in one-size-fits-all solutions. We take time to understand your unique challenges, priorities, and growth plans, and then craft <strong> bespoke reinsurance strategies</strong> that truly fit. Our goal isn’t just to manage risk—it’s to help you move forward with confidence, knowing you have a partner who listens, advises, and delivers when it matters most.

                    </p>

                    <p>
                        <strong> Let’s build something lasting together</strong>. Reach out to discover how ERIM Group can support your journey—today, tomorrow, and through every phase of your growth.

                    </p>
                </div>


            </div>
        </div>
    </section>




    <section class="projects " id="section_9">
        <div class="container">
            <div class="row">

                <div class="col-lg-10 col-12 mb-5">
                    <h2 class="mb-3">Our Global Presence</h2>
                </div>

                <div class="col-lg-6 col-12 mb-5">
                    <!-- <img src="{{ asset('assets/images/risk_managment.jpg') }}" class="img-fluid projects-image" alt=""> -->

                    <h2 class="mt-3 mb-1">Contact Us </h2>

                    <p>Mauritius Office </p>
                    <p>Address </p>

                </div>

                <div class="col-lg-6 col-12 mb-5">




                    <h2 class="mt-3 mb-1">UAE Office
                    </h2>

                    <p>UAE Office
                    </p>
                    <p>Address </p>


                </div>



            </div>
        </div>
    </section>


    <section class="contact" id="section_10">

        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#f9c10b" fill-opacity="1" d="M0,288L48,272C96,256,192,224,288,197.3C384,171,480,149,576,165.3C672,181,768,235,864,250.7C960,267,1056,245,1152,250.7C1248,256,1344,288,1392,304L1440,320L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>

        <div class="contact-container-wrap">
            <div class="container">
                <div class="row">

                    <div class="col-lg-6 col-12">
                        <form class="custom-form contact-form" action="" method="post" role="form">
                            <small class="small-title">Contact </small>

                            <h2 class="mb-5">Inquiry Form</h2>

                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-12">
                                    <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" required="">
                                </div>

                                <div class="col-lg-6 col-md-6 col-12">
                                    <input type="text" name="comp_name" id="comp_name" class="form-control" placeholder="Company Name" required="">
                                </div>

                                <div class="col-lg-6 col-md-6 col-12">
                                    <input type="email" name="email" id="email" pattern="[^ @]*@[^ @]*" class="form-control" placeholder="your@company.com" required="">
                                </div>

                                <div class="col-lg-6 col-md-6 col-12">
                                    <input type="text" name="phone" id="phone" class="form-control" placeholder="phone number" required="">
                                </div>


                                <div class="col-12">
                                    <textarea class="form-control" rows="7" id="message" name="message" placeholder="Message"></textarea>

                                    <button type="submit" class="form-control">Submit</button>
                                </div>

                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>




</main>


</body>

 
<!-- footer  -->
<script>
    $(document).ready(function() {
        $('select[name="language"]').change(function() {
            var selectedLanguage = $(this).val();
            console.log(selectedLanguage, "selectedLanguage");
            window.location.href = "{{ url('') }}/?language=" + selectedLanguage;
        });
    });
</script>


@endsection