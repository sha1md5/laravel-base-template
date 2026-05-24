<x-admin.layout :title="__('admin.dashboard_title')">
    <x-admin.card :title="__('admin.dashboard_title')" :subtitle="auth()->user()->email">
        <x-admin.tool-link :href="$horizonUrl" name="Horizon" :description="__('admin.horizon_description')" />
        <x-admin.tool-link :href="$telescopeUrl" name="Telescope" :description="__('admin.telescope_description')" />
        <x-admin.tool-link :href="$apiDocsUrl" :name="__('admin.api_docs')" :description="__('admin.api_docs_description')" />

        <hr style="border: none; border-top: 1px solid #334155; margin: 20px 0;">

        <x-admin.logout-button />
    </x-admin.card>

    <x-admin.language-picker fixed />
</x-admin.layout>
