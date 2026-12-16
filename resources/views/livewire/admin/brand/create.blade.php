<!-- main-content-wrap -->
<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Brand infomation</h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li>
                <a href="{{ route('admin.dashboard') }}">
                    <div class="text-tiny">Dashboard</div>
                </a>
            </li>
            <li>
                <i class="icon-chevron-right"></i>
            </li>
            <li>
                <a href="{{ route('admin.brand') }}">
                    <div class="text-tiny">Brands</div>
                </a>
            </li>
            <li>
                <i class="icon-chevron-right"></i>
            </li>
            <li>
                <div class="text-tiny">New Brand</div>
            </li>
        </ul>
    </div>
    <!-- new-brand -->
    <div class="wg-box">
        <form class="form-new-product form-style-1" wire:submit.prevent="storeBrand()" action="" method="POST"
            enctype="multipart/form-data">
            @csrf
            <fieldset class="name">
                <div class="body-title">Brand Name <span class="tf-color-1">*</span>
                </div>
                <input class="flex-grow" type="text" placeholder="Brand name" name="name" tabindex="0"
                    value="" aria-required="true" required="" wire:model.lazy='name'>
                @error('name')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </fieldset>
            <fieldset class="name">
                <div class="body-title">Brand Slug <span class="tf-color-1">*</span>
                </div>
                <input class="flex-grow" type="text" placeholder="Brand Slug" name="slug" tabindex="0"
                    value="" aria-required="true" required="" wire:model='slug'>
                <div class="text-tiny">Generated from the name; a number is added if it is already taken. Edit it to set your own.</div>
                @error('slug')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </fieldset>
            <fieldset>
                <div class="body-title">Upload image <span class="tf-color-1">*</span>
                </div>
                <div class="upload-image flex-grow">
                    @if ($image)
                        <div class="item" id="imgpreview">
                            <img src="{{ $image->temporaryUrl() }}" class="effect8" alt="">
                        </div>
                    @endif
                    <div id="upload-file" class="item up-load">
                        <label class="uploadfile" for="myFile">
                            <span class="icon">
                                <i class="icon-upload-cloud"></i>
                            </span>
                            <span class="body-text">Drop your image here or select <span class="tf-color">click
                                    to browse</span></span>
                            <input type="file" id="myFile" name="image" accept="image" wire:model.live='image'>
                        </label>
                    </div>
                </div>
            </fieldset>
            <div class="bot">
                <div></div>
                <button class="tf-button w208" type="submit">Save</button>
            </div>
        </form>
    </div>
</div>
