<x-main-layout
    title="Releases"
    description="View the incremental releases of {{ config('app.name') }}"
>
    <h1 class="text-3xl font-semibold tracking-wider text-center mb-5">Releases</h1>

    <h2 class="text-xl font-semibold tracking-wider text-left mt-10">v2.0.2</h2>
    <p>17/12/2026 Performance improvements, minor bug fixes, quality of life fixes.</p>
    <ul class="list-disc ml-5">
        <li class="my-3">Added buy me a coffee donation option.</li>
        <li class="my-3">Updated backend and frontend for security.</li>
        <li class="my-3">Clear attendee data when deleted.</li>
        <li class="my-3">Fixed text on footer.</li>
        <li class="my-3">Improved screen reader button text.</li>
        <li class="my-3">Fix(?) captcha not showing on mobile.</li>
        <li class="my-3">Fixed tabbing issue.</li>
        <li class="my-3">Fixed accidental double form submissions.</li>
        <li class="my-3">Improved speed of swiping to add availability on polls.</li>
        <li class="my-3">Updated validation on some fields.</li>
        <li class="my-3">Fixed mobile layout for meetings with long titles.</li>
        <li class="my-3">When returning to page with rota, get the latest rota data.</li>
    </ul>

    <h2 class="text-xl font-semibold tracking-wider text-left mt-10">v2.0.1</h2>
    <p>26/10/2026 Minor bug fixes and changes for previous release.</p>
    <ul class="list-disc ml-5">
        <li class="my-3">Fixed an issue with padding.</li>
        <li class="my-3">Removed locally built assets from git.</li>
        <li class="my-3">Added delete routine for expired rotas.</li>
        <li class="my-3">Allowed touch events on rotas.</li>
    </ul>

    <h2 class="text-xl font-semibold tracking-wider text-left mt-10">v2.0.0</h2>
    <p>24/10/2026 Major update for 2026.</p>
    <ul class="list-disc ml-5">
        <li class="my-3">Updated backend and frontend for security.</li>
        <li class="my-3">Added rota system (still in beta).</li>
        <li class="my-3">Added site wide messages.</li>
        <li class="my-3">Added instruction page.</li>
        <li class="my-3">Updated error pages.</li>
    </ul>

    <h2 class="text-xl font-semibold tracking-wider text-left mt-10">v1.2.0</h2>
    <p>28/03/2026 security update, donation prompt.</p>
    <ul class="list-disc ml-5">
        <li class="my-3">Updated backend and frontend for security.</li>
        <li class="my-3">Added a donation prompt when creating a meeting as well as a button in the header.</li>
    </ul>

    <h2 class="text-xl font-semibold tracking-wider text-left mt-10">v1.1.1</h2>
    <p>20/02/2026 Minor security update.</p>
    <ul class="list-disc ml-5">
        <li class="my-3">Updated backend and frontend for security.</li>
    </ul>

    <h2 class="text-xl font-semibold tracking-wider text-left mt-10">v1.1.0</h2>
    <p>17/07/2025 Fixing bugs, adding minor features, etc.</p>
    <ul class="list-disc ml-5">
        <li class="my-3">Updated backend and frontend for security.</li>
        <li class="my-3">Added admin error notifications.</li>
        <li class="my-3">Customised the error pages.</li>
        <li class="my-3">Created an automated end-end test suite using laravel dusk.</li>
        <li class="my-3">Clear selected day when switching to adding availability (this was causing border issues)</li>
        <li class="my-3">Fixed data being cleared when submission fails due to network issues.</li>
        <li class="my-3">Automatically refresh CSRF tokens on submission if needed.</li>
        <li class="my-3">Added disco animation.</li>
        <li class="my-3">Allow swiping on optional period meeting when not in add availability mode.</li>
        <li class="my-3">Added releases page.</li>
        <li class="my-3">Fixed issue when increasing size of viewport on last page of a meeting.</li>
        <li class="my-3">Added donation page.</li>
        <li class="my-3">Made various code improvements.</li>
    </ul>

    <h2 class="text-xl font-semibold tracking-wider text-left mt-10">v1.0.0</h2>
    <p>16/03/2025 The initial release of the system.</p>
    <ul class="list-disc ml-5">
        <li class="my-3">Creating encrypted optional period and entire period meetings.</li>
        <li class="my-3">Added ability of adding availability to a poll.</li>
        <li class="my-3">Added ability to remove availability from a poll</li>
        <li class="my-3">Added destruction dates.</li>
        <li class="my-3">Added FAQ page.</li>
    </ul>
</x-main-layout>