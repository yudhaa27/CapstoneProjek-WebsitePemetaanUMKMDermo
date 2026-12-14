<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UmkmRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:business_categories,id'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'business_scale' => ['required', 'in:mikro,kecil,menengah'],
            'sales_channel' => ['required', 'in:offline,online,gabungan'],
            'product_type' => ['required', 'in:makanan,minuman,kerajinan,pakaian,pertanian,lainnya'],
            'market_reach' => ['required', 'in:lokal,regional,nasional,internasional'],
            'service_type' => ['required', 'in:offline,online,offline_dan_online'],
            'business_legality' => ['required', 'in:memiliki_legalitas,belum_memiliki_legalitas'],
            'ownership_status' => ['required', 'in:milik_sendiri,sewa,lainnya'],
            'public_phone' => ['nullable', 'string', 'max:25'],
            'photo' => ['nullable', 'prohibits:photos,primary_photo_id,primary_photo_index', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'photos' => ['sometimes', 'array', 'list', 'max:5'],
            'photos.*' => ['bail', 'required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'remove_photo_ids' => ['sometimes', 'array', 'list', 'max:5'],
            'remove_photo_ids.*' => ['required', 'integer', 'min:1', 'distinct'],
            'primary_photo_id' => ['nullable', 'integer', 'min:1', 'prohibits:primary_photo_index'],
            'primary_photo_index' => ['nullable', 'integer', 'between:0,4'],
            'status' => ['required', 'in:draft,published,archived'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama usaha wajib diisi.',
            'category_id.required' => 'Silakan pilih kategori usaha.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'address.required' => 'Alamat lokasi UMKM wajib diisi.',
            'business_scale.required' => 'Pilih skala usaha.',
            'sales_channel.required' => 'Pilih metode penjualan.',
            'product_type.required' => 'Pilih jenis produk untuk analisis clustering.',
            'product_type.in' => 'Pilihan jenis produk tidak valid.',
            'market_reach.required' => 'Pilih jangkauan pemasaran usaha.',
            'market_reach.in' => 'Pilihan jangkauan pemasaran tidak valid.',
            'service_type.required' => 'Pilih jenis pelayanan usaha.',
            'service_type.in' => 'Pilihan jenis pelayanan tidak valid.',
            'business_legality.required' => 'Pilih status legalitas usaha.',
            'business_legality.in' => 'Pilihan legalitas usaha tidak valid.',
            'ownership_status.required' => 'Pilih status kepemilikan tempat usaha.',
            'ownership_status.in' => 'Pilihan status kepemilikan tidak valid.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'photos.max' => 'Pilih maksimal 5 foto dalam satu unggahan.',
            'photos.*.image' => 'File harus berupa gambar yang valid.',
            'photos.*.mimes' => 'Gunakan file JPG, JPEG, PNG, atau WebP.',
            'photos.*.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
