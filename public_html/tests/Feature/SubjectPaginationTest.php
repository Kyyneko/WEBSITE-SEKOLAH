<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_subject_row_numbers_continue_and_the_pager_appears_once_below_the_table(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        foreach (range(1, 7) as $number) {
            Subject::factory()->create(['name' => "Mata pelajaran {$number}"]);
        }

        foreach ([1 => range(1, 6), 2 => [7]] as $page => $expectedNumbers) {
            $response = $this->actingAs($admin)->get(route('subjects.index', ['page' => $page]));
            $response->assertOk();

            $document = new DOMDocument;
            $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
            $xpath = new DOMXPath($document);
            $numbers = $xpath->query('//table/tbody/tr/td[1]');
            $pager = '//nav[@aria-label="Halaman daftar"]';

            $this->assertSame($expectedNumbers, array_map(
                fn ($cell) => (int) trim($cell->textContent),
                iterator_to_array($numbers)
            ));
            $this->assertSame(1, $xpath->query($pager)->length);
            $this->assertSame(0, $xpath->query('//table'.$pager)->length);
            $this->assertSame(1, $xpath->query($pager.'/descendant::a[@rel="'.($page === 1 ? 'next' : 'prev').'"]')->length);
        }
    }
}
