<?php
use Livewire\Volt\Component;
use App\Models\Category;
use App\Models\SubCategory;

new class extends Component {

    public string|int $categoryId    = '';
    public string|int $subCategoryId = '';
    public array      $subOptions    = [];

    public function mount(?int $categoryId = null, ?int $subCategoryId = null): void
    {
        if ($categoryId) {
            $this->categoryId    = $categoryId;
            $this->subOptions    = SubCategory::where('category_id', $categoryId)
                ->orderBy('name')->pluck('name', 'id')->toArray();
            $this->subCategoryId = $subCategoryId ?? '';
        }
    }

    public function updatedCategoryId(): void
    {
        $this->subCategoryId = '';
        $this->subOptions    = $this->categoryId
            ? SubCategory::where('category_id', $this->categoryId)
                ->orderBy('name')
                ->pluck('name', 'id')
                ->toArray()
            : [];
    }

    public function with(): array
    {
        return [
            'categoryOptions' => Category::orderBy('name')->pluck('name', 'id')->toArray(),
        ];
    }
};
?>

<div class="space-y-4">

    <x-form-select
        name="categoryId"
        label="Category"
        :options="$categoryOptions"
        :selected="$categoryId"
        wire:model.live="categoryId"
        :error="$errors->first('categoryId')"
        required
    />

    <x-form-select
        name="subCategoryId"
        label="Sub-category"
        :options="$subOptions"
        :selected="$subCategoryId"
        wire:model="subCategoryId"
        :disabled="!$categoryId"
        placeholder="{{ $categoryId ? '-- Select Sub-category --' : '-- Select Category first --' }}"
        :error="$errors->first('subCategoryId')"
    />

</div>
