# BAZRide — Public Website Specification

## 1. Project Objective

Design and develop the public-facing website for BAZRide within the existing Laravel application.

The website should serve as the primary marketing and information platform for BAZRide.

Its main objectives are:

1. Attract school bus and van operators.
2. Communicate the problems BAZRide solves.
3. Explain the platform's value propositions.
4. Introduce the two-way reputation system.
5. Build confidence among Providers and Guardians.
6. Guide visitors towards appropriate registration or sign-in destinations where available.

The website should not look like a generic software template.

Claude is expected to research, conceptualise, design, and implement a distinctive website experience.

## 2. Target Audience Priority

### Primary: Providers

The homepage should primarily target school bus and van operators.

The messaging should focus on their daily operational problems:
- Payment collection.
- Unpaid invoices.
- Manual record keeping.
- Customer history.
- Managing students and routes.
- Business administration.

### Secondary: Guardians

Guardians are important users of the platform.

The website should provide a clear explanation of:
- How Guardians interact with Providers.
- Subscription and invoice management.
- Payment records.
- Provider reputation profiles.
- Two-way reviews.

Do not give both audiences equal priority on the homepage.

## 3. Main Marketing Themes

### Theme A — Business Management

Position BAZRide as a platform that helps operators organise their business operations.

Focus on outcomes rather than simply listing software modules.

### Theme B — Payment Accountability

Highlight:
- Automated invoice generation.
- Payment due dates.
- Overdue payment identification.
- Subscription status visibility.
- Better payment record management.

Avoid promising guaranteed payment collection.

### Theme C — Two-Way Reputation

This is an important differentiator.

Explain that BAZRide allows Providers and Guardians to review one another.

Key points:
- Optional feedback every four months.
- Mandatory feedback upon subscription termination.
- Provider reputation visibility to Guardians.
- Guardian reputation history visibility to Providers.

Potential messaging:

**"Know Who You're Dealing With."**

Claude should explore how to communicate this concept clearly and responsibly.

Do not present reputation information as a credit score or objective judgement.

## 4. Proposed Website Structure

This is an initial suggestion, not a fixed requirement.

Claude should research and recommend the best information architecture.

### 4.1 Home

The homepage should be the main Provider acquisition page.

Potential content sections:

- Hero section.
- Introduction to BAZRide.
- Provider pain points.
- How BAZRide addresses those problems.
- Key product capabilities.
- Payment accountability.
- Two-way reputation system.
- Guardian introduction.
- Final call to action.

Claude may propose a different section order or additional sections if justified.

### 4.2 Features

Explain BAZRide's capabilities based on real customer problems.

Avoid presenting a long list of technical modules without explaining their benefits.

### 4.3 How It Works

Explain the platform's basic user journeys.

Consider separate journeys for:
- Providers.
- Guardians.

### 4.4 For Providers

A dedicated page explaining how BAZRide helps operators manage their businesses.

### 4.5 For Guardians

A dedicated page explaining how Guardians interact with Providers through BAZRide.

### 4.6 Pricing Details

Present approved pricing information.

Clearly distinguish:
- BAZRide platform fees charged to Providers.
- Transport-service charges determined by Providers for Guardians.

Do not invent pricing plans, discounts, or free trials.

### 4.7 About Us

Introduce BAZRide and its purpose.

Ownership statement:

BAZRIDE is owned and operated by Mabo Tech Solutions Enterprise.

### 4.8 Contact Us

For general enquiries.

Do not assume that a dedicated helpdesk or ticketing system exists.

### 4.9 Legal Pages

Evaluate the following pages:

- General Terms & Conditions.
- Provider Terms & Conditions.
- Guardian Terms & Conditions.
- Payment Terms & Conditions.
- Privacy Policy.
- Provider Cancellation and Refunds Policy.
- Guardian Cancellation and Refunds Policy.

Claude may recommend a better organisation of these pages.

Legal content must be treated carefully and should be reviewed before publication.

## 5. Homepage Messaging Direction

The homepage should quickly communicate:

BAZRIDE is designed to help school bus and van operators manage their business, payment records, and customer relationships.

Potential headlines to explore:

- Know Who You're Dealing With.
- Spend Less Time Managing Records. More Time Growing Your Business.
- Better Records. Better Decisions. Better Relationships.
- A Smarter Way to Manage Your School Transport Business.

These are creative starting points, not final copy requirements.

Claude is encouraged to develop stronger messaging based on research and its own creative judgement.

## 6. Design Direction

Desired design territory:

**Modern Corporate SaaS + Startup Creativity**

Visual characteristics:
- Clean.
- Professional.
- Premium.
- Friendly.
- Technology-driven.
- Modern.
- Trustworthy.

Design considerations:
- Strong typography.
- Clear visual hierarchy.
- Good whitespace.
- Thoughtful use of cards and illustrations.
- Product-led visuals.
- Responsive layouts.
- Accessible interactions.
- Subtle animations where appropriate.

A possible colour direction:

- Deep Navy.
- Royal Blue.
- Cyan.

This is only inspiration. Claude may propose a different colour system if it has a stronger design rationale.

### Creative Freedom

The product owner wants Claude to develop its own design concept.

Do not restrict the design to a rigid layout or predefined component structure.

Claude should:
1. Research relevant SaaS websites.
2. Explore visual directions.
3. Develop its own design concept.
4. Explain the design rationale.
5. Present the proposed direction for approval.

## 7. Technical Environment

The existing BAZRide project uses Laravel.

Known environment:

### Backend

- PHP requirement: `^8.3`.
- Local PHP runtime: PHP 8.4 through Laravel Herd.
- Laravel: `^12.0`.
- Filament: `^5.0`.
- Livewire: version 4 in the current lockfile.

### Frontend

- Tailwind CSS: `^4.3.1`.
- `@tailwindcss/vite`: `^4.3.1`.
- Vite: `^7.0.7`.
- Laravel Vite Plugin: `^2.0.0`.
- Axios: `^1.11.0`.
- Node.js: `v26.14.0`.
- npm: `11.21.3`.

Claude must inspect the actual repository and lockfiles before relying on these versions.

## 8. Preferred Frontend Approach

The product owner prefers to avoid introducing additional frontend frameworks.

Preferred technologies:

- Laravel Blade.
- Tailwind CSS.
- Alpine.js.
- Livewire.
- Vite.

Use each technology according to its strengths:

### Blade
For server-rendered public pages, layouts, reusable components, and content.

### Alpine.js
For lightweight client-side interactions:
- Navigation menus.
- Dropdowns.
- Tabs.
- Modals.
- Simple UI state.

### Livewire
For interactive components that genuinely benefit from server-side state and Laravel integration.

Do not unnecessarily convert static sections into Livewire components.

### Important Restriction

Do not introduce:
- React.
- Vue.
- Inertia.
- Other frontend frameworks.

Unless there is a compelling technical reason, explain the benefits and maintenance implications first and obtain approval.

The objective is to keep the project maintainable within its existing Laravel ecosystem.

## 9. Existing Application Protection

BAZRIDE is an existing application with established functionality.

The current task concerns the public website only.

Unless explicitly authorised, Claude must not modify:

- Admin panel.
- Provider panel.
- Guardian panel.
- Authentication and authorisation.
- Filament resources.
- Existing business logic.
- Database schema.
- Existing payment workflows.
- Subscription and invoice business rules.
- Reputation system business rules.
- Existing authenticated routes.
- Existing panel layouts and assets.

Before modifying shared files such as:
- `routes/web.php`
- Global CSS.
- Vite configuration.
- Shared layouts.
- Shared JavaScript.

Claude must inspect their existing usage and explain the potential impact.

Prefer isolated public website layouts, components, styles, and routes.

Do not perform destructive operations, database resets, dependency removals, or broad upgrades.

## 10. Content Accuracy

Claude must not invent product capabilities.

In particular, do not claim that BAZRide provides:

- Real-time GPS tracking.
- Guaranteed safe transportation.
- Guaranteed payment collection.
- Automatic collection of Guardian transport payments.
- Automatic transfer of transport-service funds.
- Automatic physical suspension of pickup services.
- Verified Provider certifications.
- Customer testimonials that do not exist.
- Unverified adoption statistics.
- Partnerships or awards that have not been confirmed.

BAZRIDE does not hold Guardian-to-Provider transport funds.

BAZRIDE manages application records and subscription states. Providers retain operational authority over their actual transport services.

## 11. Working Process

Claude must work in stages.

### Stage 1 — Repository Inspection

Before editing anything:

- Inspect the project structure.
- Inspect existing routes.
- Inspect layouts and frontend assets.
- Inspect Filament panel configuration.
- Inspect frontend dependencies and configuration.
- Identify safe boundaries for the public website.

Present findings before making changes.

### Stage 2 — Research and Analysis

Research:
- Relevant school transport platforms.
- SaaS marketing websites.
- Competitor positioning.
- User experience patterns.
- Conversion strategies.

Analyse the findings and identify opportunities for BAZRide.

Distinguish actual research findings from assumptions.

### Stage 3 — Proposal

Present:
- Recommended sitemap.
- Navigation structure.
- Page objectives.
- Content hierarchy.
- Marketing strategy.
- Design concept.
- Colour system.
- Typography direction.
- Component strategy.
- Technical implementation plan.

Wait for approval before major implementation.

### Stage 4 — Development

Implement incrementally.

- Build reusable components.
- Maintain consistent design.
- Keep public pages isolated.
- Avoid unnecessary dependencies.
- Preserve existing application functionality.

### Stage 5 — Testing and Review

Check:
- Responsive behaviour.
- Desktop and mobile layouts.
- Navigation.
- Interactions.
- Accessibility basics.
- Performance.
- SEO metadata.
- Existing application functionality.

Report actual build and test results.

## 12. Outstanding Questions

Do not invent answers to unresolved matters.

Identify questions when relevant, including:

- Final public registration destinations.
- Final sign-in destinations.
- Which features are ready for public marketing.
- Approved public pricing.
- Reputation score calculation.
- Review visibility rules.
- Review moderation and dispute handling.
- Exact overdue and reactivation rules.
- Final legal policy wording.
- Whether a public Provider directory is part of the launch scope.
- Contact and support channels.
