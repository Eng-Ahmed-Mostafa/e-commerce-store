<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Brands</h3>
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
                <div class="text-tiny">Brands</div>
            </li>
        </ul>
    </div>

    <div class="wg-box">
        <div class="flex items-center justify-between gap10 flex-wrap">
            <div class="wg-filter flex-grow">
                <form class="form-search" onsubmit="return false">
                    <fieldset class="name">
                        <input type="text" placeholder="Search brands by name" class="" name="search" tabindex="2"
                            wire:model.live.debounce.400ms="search" autocomplete="off">
                    </fieldset>
                    <div class="button-submit">
                        <button class="" type="submit"><i class="icon-search"></i></button>
                    </div>
                </form>
            </div>
            <a class="tf-button style-1 w208" href="{{ route('admin.brand.create') }}"><i class="icon-plus"></i>Add
                new</a>
        </div>
        <div class="wg-table table-all-user">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($brands as $brand)
                        <tr>
                            <td>{{ $loop->iteration + $brands->firstItem() - 1 }}</td>
                            <td class="pname">
                                <div class="image">

                                    <img src="{{ \App\Support\Media::url($brand->image) }}" alt="" class="image">

                                </div>
                                <div class="name">
                                    <a href="#" class="body-title-2" title="{{ $brand->name }}">{{ $brand->name }}</a>
                                </div>
                            </td>
                            <td>{{ $brand->slug }}</td>
                            <td><a href="#" target="_blank">{{ $brand->products_count }}</a></td>
                            <td>
                                <div class="list-icon-function">
                                    <a href="{{ route('admin.brand.edit', ['brand' => $brand->id]) }}">
                                        <div class="item edit">
                                            <i class="icon-edit-3"></i>
                                        </div>
                                    </a>

                                    <div class="item text-danger delete" wire:click="deleteBrand({{ $brand->id }})">
                                        <i class="icon-trash-2"></i>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                                        @if ($brands->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center">
                                    {{ $search !== '' ? 'No brands found matching "' . $search . '".' : 'No brands yet.' }}
                                </td>
                            </tr>
                        @endif

</tbody>
            </table>
        </div>
        <div class="divider"></div>
        <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
            {{ $brands->links('livewire::bootstrap') }}
        </div>
    </div>
</div>
