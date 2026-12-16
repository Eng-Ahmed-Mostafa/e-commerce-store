<?php

namespace App\Livewire\Admin\Brand;

use App\Enum\ModeType;
use App\Interface\Http\Admin\Brands\BrandInterface;
use App\Models\Brand;
use App\Support\Slug;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;


class Index extends Component
{
    use WithFileUploads, WithPagination;


    /**
     * Properties
     */
    public ModeType $mode = ModeType::DISPLAY;

    public ?Brand $brand = null;

    protected BrandInterface $brandRepository;

    public string $name = '';

    public string $slug = '';

    /** True while the slug is the one generated from the name. */
    public bool $slugIsAuto = true;

    public $image = null;

    public string $existingImage = '';

    /** Search term kept in the query string so it survives pagination. */
    #[Url]
    public string $search = '';

    /**
     * Summary of boot
     * @param BrandInterface $brandRepository
     * @return void
     */
    public function boot(BrandInterface $brandRepository): void
    {
        $this->brandRepository = $brandRepository;
    }

    /**
     * Summary of mount
     * @return void
     */
    public function mount(): void
    {
        $route = request()->route();

        $this->mode = match ($route->getName()) {
            'admin.brand' => ModeType::DISPLAY,
            'admin.brand.create' => ModeType::CREATE,
            'admin.brand.edit' => ModeType::EDIT,
            default => ModeType::DISPLAY,
        };

        if ($this->mode === ModeType::EDIT) {

            $brand = $route->parameter('brand');

            if ($brand instanceof Brand) {
                $this->brand = $brand;
                $this->name = $brand->name;
                $this->slug = $brand->slug;
                $this->slugIsAuto = Slug::isGenerated($brand->slug, $brand->name);
                $this->existingImage = $brand->image ?? '';
                $this->image = '';
            }
        }
    }

    /**
     * Summary of render
     * @return \Illuminate\Contracts\View\View
     */
    public function updatedSearch(): void
    {
        $this->search = trim($this->search);
        $this->resetPage();
    }

    public function render()
    {
        $brands = $this->mode === ModeType::DISPLAY
            ? Brand::query()
                ->withCount('products')
                ->when($this->search !== '', fn ($query) => $query->where('name', 'like', '%' . $this->search . '%'))
                ->paginate(10)
            : collect();
        return view('livewire.admin.brand.index', compact('brands'))->layout('layouts.admin');
    }



    /**
     * Summary of rules
     * @return array{image: string[], image.*: string[], name: string[], slug: array<string|\Illuminate\Validation\Rules\Unique>}
     */
    protected function rules(): array
    {
        $slugRule = Rule::unique('brands', 'slug');

        if ($this->mode === ModeType::EDIT && $this->brand) {
            $slugRule->ignore($this->brand->id);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', $slugRule],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:1024'],
        ];
    }



    /**
     * Summary of storeBrand
     * @return void
     */
    public function storeBrand(): void {
        $this->mode = ModeType::CREATE;
        $this->slug = $this->resolveSlug();
        $this->validate();

        try {
            $data = $this->brandData();

            $this->brandRepository->create($data);

            $this->resetForm();

            session()->flash('success', 'Brand created successfully.');

            $this->redirectRoute('admin.brand', navigate: true);
        } catch (\Throwable $e) {
            session()->flash('error', 'Error creating brand: ' . $e->getMessage());
        }
    }



    /**
     * Summary of updateBrand
     * @return void
     */
    public function updateBrand(): void
    {
        if (!$this->brand) {
            return;
        }

        $this->mode = ModeType::EDIT;

        $this->slug = $this->resolveSlug();
        $this->validate();
        try {
            $data = $this->brandData();

            $this->brandRepository->update($this->brand, $data);

            // Only the file that a new upload replaced is deleted; an edit that
            // uploads nothing keeps the image the brand already had.
            if ($data['image'] !== '' && $data['image'] !== $this->existingImage) {
                $this->removeImage();
            }

            $this->resetForm();

            session()->flash('success', 'Brand updated successfully.');

            $this->redirectRoute('admin.brand', navigate: true);
        } catch (\Throwable $e) {
            session()->flash('error', 'Error updating brand: ' . $e->getMessage());
        }
    }

    /**
     * Summary of uploadImage
     * @param mixed $path
     * @return array<bool|string>
     */
    public function uploadImages($path): array
    {
        return $this->brandRepository->uploadImage($this->image, $path);
    }

    /**
     * Summary of removeImage
     * @return void
     */
    public function removeImage(): void
    {
        if ($this->mode === ModeType::EDIT) {
            $this->brandRepository->removeImage($this->existingImage);
        }
    }

    /**
     * Summary of brandData
     * @return array{image: array<bool|string>, name: string, slug: string}
     */
    protected function brandData(): array
    {
        $storageImage = $this->brandRepository->uploadImage($this->image, 'brands');

        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'image' => $storageImage !== '' ? $storageImage : $this->existingImage,
        ];
    }


    /**
     * Summary of deleteBrand
     * @param int $id
     * @return void
     */
    public function deleteBrand(int $id): void
    {
        try {

            $brand = Brand::findOrFail($id);

            $this->brandRepository->delete($brand);

            session()->flash('success', 'Brand deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {

            if ($e->getCode() === '23000') {
                session()->flash('error', 'Cannot delete brand because it is associated with other records.');
            } else {
                session()->flash('error', 'Error deleting brand: ' . $e->getMessage());
            }
        } catch (\Throwable $e) {

            session()->flash('error', 'Error deleting brand: ' . $e->getMessage());
        }
    }


    /**
     * Summary of resetForm
     * @return void
     */
    protected function resetForm(): void
    {
        $this->reset([
            'brand',
            'name',
            'slug',
            'image',
            'existingImage',
        ]);

        $this->mode = ModeType::DISPLAY;
        $this->slugIsAuto = true;
    }

    /**
     * Summary of nameUpdated
     * @return void
     */
    public function updatedName(): void
    {
        if ($this->slugIsAuto) {
            $this->slug = Slug::unique('brands', $this->name, $this->brand?->id);
        }
    }

    public function updatedSlug(): void
    {
        // A slug typed by hand is kept, and never rewritten from the name.
        $this->slugIsAuto = false;
    }

    /**
     * The slug to save: generated from the name and made unique, or exactly
     * what was typed when it was set by hand.
     */
    protected function resolveSlug(): string
    {
        $typed = trim($this->slug);

        if ($typed === '' || $this->slugIsAuto || Slug::isGenerated($typed, $this->name)) {
            return Slug::unique('brands', $this->name !== '' ? $this->name : $typed, $this->brand?->id);
        }

        return $typed;
    }

}
