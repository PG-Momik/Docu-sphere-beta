<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\DocumentRevision;
use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'content' => '# ' . $this->faker->sentence() . "\n\n" . $this->faker->paragraphs(3, true),
            'order' => 0,
            'is_folder' => false,
            'is_starred' => false,
            'is_draft' => false,
            'disabled' => false,
            'url' => null,
            'parent_id' => null,
        ];
    }

    /**
     * Configure the model factory.
     *
     * @return $this
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Document $document) {
            // Only create revisions for actual documents, not folders.
            if (! $document->is_folder) {
                DocumentRevision::factory()->create([
                    'document_id' => $document->id,
                    // Use the document's own content for the first revision
                    'content' => $document->content,
                    'version_name' => 'Initial Version',
                ]);
            }
        });
    }
}