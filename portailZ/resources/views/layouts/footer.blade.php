<footer class="mt-auto bg-emerald-700 border-t border-emerald-800 text-white py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4">
        <p class="text-sm text-emerald-100">
            &copy; {{ date('Y') }} <span class="font-semibold text-white">{{ __('footer.brand') }}</span>. {{ __('footer.all_rights_reserved') }}
        </p>
        <div class="flex space-x-6 text-sm text-emerald-100">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ __('footer.home') }}</a>
            <a href="{{ route('contact.index') }}" class="hover:text-white transition-colors">{{ __('contact.menu') }}</a>
            <a href="{{ route('privacy.policy') }}" class="hover:text-white transition-colors">{{ __('footer.privacy_policy') }}</a>
        </div>
    </div>
</footer>