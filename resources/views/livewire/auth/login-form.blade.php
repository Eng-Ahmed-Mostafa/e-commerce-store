<main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="login-register container">
        <ul class="nav nav-tabs mb-5" id="login_register" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link nav-link_underscore active" id="login-tab" data-bs-toggle="tab" href="#tab-item-login"
                    role="tab" aria-controls="tab-item-login" aria-selected="true">Login</a>
            </li>
        </ul>
        <div class="tab-content pt-2" id="login_register_tab_content">
            <div class="tab-pane fade show active" id="tab-item-login" role="tabpanel" aria-labelledby="login-tab">
                <div class="login-form">
                    <form method="POST" action="#" name="login-form" wire:submit.prevent="login"
                        class="needs-validation" novalidate="">
                        <div class="form-floating mb-3">
                            <input class="form-control form-control_gray " name="email" value="" required=""
                                autocomplete="email" autofocus="" wire:model="email" placeholder=" ">
                            <label for="email">Email address <span class="text-danger fs-3">*</span></label>
                        </div>
                        @error('email')
                            <p class="field-error" role="alert">{{ $message }}</p>
                        @enderror

                        <div class="pb-3"></div>

                        <div class="form-floating mb-3">
                            <input id="password" type="password" class="form-control form-control_gray "
                                name="password" required="" autocomplete="current-password" wire:model="password" placeholder=" ">
                            <label for="customerPasswodInput">Password <span class="text-danger fs-3">*</span></label>
                        </div>
                        @error('password')
                            <p class="field-error" role="alert">{{ $message }}</p>
                        @enderror

                        <button class="btn btn-primary w-100 text-uppercase" type="submit">Log In</button>

                        <div class="customer-option mt-4 text-center">
                            <span class="text-secondary">No account yet?</span>
                            <a href="{{ route('register') }}" class="btn-text js-show-register">Create Account</a> | <a
                                href="{{ route('dashboard') }}" class="btn-text js-show-register">My Account</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>
