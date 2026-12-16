<!-- main-content-wrap -->
<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Category infomation</h3>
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
                <a href="{{ route('admin.category') }}">
                    <div class="text-tiny">Categories</div>
                </a>
            </li>
            <li>
                <i class="icon-chevron-right"></i>
            </li>
            <li>
                <div class="text-tiny">Edit Category</div>
            </li>
        </ul>
    </div>
    <!-- new-category -->
    <div class="wg-box">
        <form class="form-new-product form-style-1" wire:submit.prevent="updateCategory()" action="" method="POST"
            enctype="multipart/form-data">
            @csrf
            <fieldset class="name">
                <div class="body-title">Category Name <span class="tf-color-1">*</span>
                </div>
                <input class="flex-grow" type="text" placeholder="Category name" name="name" tabindex="0"
                    value="" aria-required="true" required="" wire:model.lazy='name'>
            </fieldset>
            <fieldset class="name">
                <div class="body-title">Category Slug <span class="tf-color-1">*</span>
                </div>
                <input class="flex-grow" type="text" placeholder="Category Slug" name="slug" tabindex="0"
                    value="" aria-required="true" required="" wire:model='slug'>
                <div class="text-tiny">Generated from the name; a number is added if it is already taken. Edit it to set your own.</div>
                @error('slug')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </fieldset>
            <fieldset>
                <div class="body-title">Upload images <span class="tf-color-1">*</span>
                </div>
                <div class="upload-image flex-grow">
                    @if (!empty($images))
                        @foreach ($images as $image)
                            <div class="item">
                                <img src="{{ $image->temporaryUrl() }}" class="effect8" alt="">
                            </div>
                        @endforeach
                    @else
                        @foreach ($existingImages as $image)
                            <div class="item">
                                <img src="{{ \App\Support\Media::url($image) }}" class="effect8" alt="">
                            </div>
                        @endforeach
                    @endif

                    <div id="upload-file" class="item up-load">
                        <label class="uploadfile" for="myFile">
                            <span class="icon">
                                <i class="icon-upload-cloud"></i>
                            </span>
                            <span class="body-text">Drop your images here or select <span class="tf-color">click
                                    to browse</span></span>
                            <input type="file" id="myFile" name="image" multiple accept="image/*"
                                wire:model.live='images'>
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
