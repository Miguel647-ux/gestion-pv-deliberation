<?php

namespace App\Http\Requests;

use App\Models\DeliberationPv;
use App\Models\Level;
use App\Models\Program;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreDeliberationPvRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isDa() || $this->user()->isCd());
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user();

        // Un CD ne peut déposer que pour sa propre filière
        if ($user && ! $user->isDa()) {
            $this->merge([
                'program_id' => $user->program_id,
            ]);
        }
    }

    public function rules(): array
{
    return [
        'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
        'deliberation_date'=> ['required', 'date'],
        'items'            => ['required', 'array', 'min:1'],
        'items.*.class_id' => ['required', 'integer', 'exists:class_rooms,id'],
        'items.*.file'     => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
    ];
}

public function after(): array
{
    return [
        function (Validator $validator) {
            $items = $this->input('items', []);
            if (! is_array($items)) return;

            $seen = [];
            foreach ($items as $index => $item) {
                $classId = (int) ($item['class_id'] ?? 0);
                if ($classId === 0) continue;

                if (isset($seen[$classId])) {
                    $validator->errors()->add("items.$index.class_id", "Cette classe est déjà utilisée dans ce lot.");
                }
                $seen[$classId] = true;
            }
        },
    ];
}
}