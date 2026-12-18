<?php

namespace EducationEventsManager\Taxonomies;

use PHPUnit\Framework\TestCase;
use WP_Error;
use WP_Taxonomy;
use WP_Term;
use WpService\Contracts\__;
use WpService\Contracts\AddAction;
use WpService\Contracts\AddFilter;
use WpService\Contracts\GetOption;
use WpService\Contracts\RegisterTaxonomy;
use WpService\Contracts\TermExists;
use WpService\Contracts\UpdateOption;
use WpService\Contracts\WpInsertTerm;
use WpService\Contracts\WpUpdateTerm;

class TaxonomyTest extends TestCase
{
    /**
     * @testdox registers taxonomy on init hook
     */
    public function testRegistersTaxonomyOnInitHook(): void
    {
        $wpService = static::createWpService();
        $taxonomy  = new Subject($wpService);

        $taxonomy->addHooks();
        $wpService->addedActions['init'][0]();

        static::assertArrayHasKey('subject', $wpService->registeredTaxonomies);
        static::assertSame('offering', $wpService->registeredTaxonomies['subject']['objectType']);
        static::assertSame('Subjects and areas', $wpService->registeredTaxonomies['subject']['args']['labels']['name']);
    }

    /**
     * @testdox $class is a REST filter named $name on offerings
     * @dataProvider taxonomyProvider
     */
    public function testTaxonomyIsFilterableInRest(string $class, string $name): void
    {
        $taxonomy = new $class(static::createWpService());
        $args     = $taxonomy->getArgs();

        static::assertSame($name, $taxonomy->getName());
        static::assertSame('offering', $taxonomy->getObjectType());
        static::assertTrue($args['show_in_rest']);
        static::assertTrue($args['public']);
        static::assertFalse($args['meta_box_cb'], 'Terms are assigned through ACF taxonomy fields');
    }

    /**
     * @testdox $class seeds terms keyed by slug
     * @dataProvider taxonomyProvider
     */
    public function testSeedIsKeyedBySlug(string $class, string $name, array $expectedSlugs): void
    {
        $taxonomy = new $class(static::createWpService());

        static::assertSame($expectedSlugs, array_keys($taxonomy->getSeed()));
    }

    /**
     * @testdox seed() creates missing terms and remembers that the seed is done
     */
    public function testSeedCreatesMissingTermsAndStoresHash(): void
    {
        $wpService                = static::createWpService();
        $wpService->existingTerms = ['scheduled'];

        (new OfferingType($wpService))->seed();

        static::assertSame([['On demand', 'offering-type', ['slug' => 'on-demand']]], $wpService->insertedTerms);
        static::assertSame([[1, 'offering-type', ['name' => 'Upcoming dates']]], $wpService->updatedTerms);
        static::assertArrayHasKey('education_events_manager_seeded_offering-type', $wpService->options);
    }

    /**
     * @testdox seed() does not query terms again once the seed is stored
     */
    public function testSeedSkipsWhenAlreadySeeded(): void
    {
        $wpService = static::createWpService();
        (new OfferingType($wpService))->seed();
        $wpService->termExistsCalls = 0;
        $wpService->insertedTerms   = [];

        (new OfferingType($wpService))->seed();

        static::assertSame(0, $wpService->termExistsCalls);
        static::assertSame([], $wpService->insertedTerms);
    }

    /**
     * @testdox seed() runs again when a term is added to the seed
     */
    public function testSeedRunsAgainWhenSeedChanges(): void
    {
        $wpService                                                           = static::createWpService();
        $wpService->options['education_events_manager_seeded_offering-type'] = md5((string) json_encode(['scheduled' => 'Upcoming dates']));

        (new OfferingType($wpService))->seed();

        static::assertSame(2, $wpService->termExistsCalls);
    }

    /**
     * @testdox seed() tries again on the next request if a term could not be created
     */
    public function testSeedIsNotStoredWhenInsertFails(): void
    {
        $wpService              = static::createWpService();
        $wpService->insertFails = true;

        (new OfferingType($wpService))->seed();

        static::assertArrayNotHasKey('education_events_manager_seeded_offering-type', $wpService->options);
    }

    /**
     * @testdox seed() runs again and renames existing terms when a seed name changes
     */
    public function testSeedRenamesExistingTermsWhenNameChanges(): void
    {
        $wpService                                                           = static::createWpService();
        $wpService->existingTerms                                            = ['scheduled', 'on-demand'];
        $wpService->options['education_events_manager_seeded_offering-type'] = md5((string) json_encode(['scheduled' => 'Old name', 'on-demand' => 'On demand']));

        (new OfferingType($wpService))->seed();

        static::assertSame([], $wpService->insertedTerms);
        static::assertCount(2, $wpService->updatedTerms);
        static::assertSame(['name' => 'Upcoming dates'], $wpService->updatedTerms[0][2]);
    }

    /**
     * @testdox only taxonomies sorted by seed hook into get_terms
     */
    public function testOnlySeedSortedTaxonomiesHookIntoGetTerms(): void
    {
        $schoolForm = static::createWpService();
        (new SchoolForm($schoolForm))->addHooks();

        $subject = static::createWpService();
        (new Subject($subject))->addHooks();

        static::assertArrayHasKey('get_terms', $schoolForm->addedFilters);
        static::assertArrayNotHasKey('get_terms', $subject->addedFilters);
    }

    /**
     * @testdox sortTermsBySeed() lists target groups in seed order, unknown terms last
     */
    public function testSortTermsBySeedUsesSeedOrder(): void
    {
        $taxonomy = new SchoolForm(static::createWpService());
        $terms    = static::terms(['upper-secondary', 'custom', 'f-3', 'preschool', 'after-school-centre']);

        $sorted = $taxonomy->sortTermsBySeed($terms, ['school-form'], ['orderby' => 'name', 'order' => 'ASC']);

        static::assertSame(['preschool', 'after-school-centre', 'f-3', 'upper-secondary', 'custom'], array_column($sorted, 'slug'));
    }

    /**
     * @testdox sortTermsBySeed() leaves the result alone for $case
     * @dataProvider unsortedQueryProvider
     */
    public function testSortTermsBySeedLeavesOtherQueriesAlone(string $case, mixed $terms, ?array $taxonomies, array $args): void
    {
        $taxonomy = new SchoolForm(static::createWpService());

        static::assertSame($terms, $taxonomy->sortTermsBySeed($terms, $taxonomies, $args));
    }

    public static function unsortedQueryProvider(): array
    {
        $terms = static::terms(['upper-secondary', 'preschool']);

        return [
            ['another taxonomy', $terms, ['subject'], []],
            ['several taxonomies', $terms, ['school-form', 'subject'], []],
            ['an explicit order', $terms, ['school-form'], ['orderby' => 'slug']],
            ['a count', '2', ['school-form'], ['fields' => 'count']],
            ['term ids', [8, 4], ['school-form'], ['fields' => 'ids']],
        ];
    }

    private static function terms(array $slugs): array
    {
        return array_map(function (string $slug) {
            $term       = new WP_Term(new \stdClass());
            $term->slug = $slug;
            return $term;
        }, $slugs);
    }

    public static function taxonomyProvider(): array
    {
        return [
            [OfferingType::class, 'offering-type', ['scheduled', 'on-demand']],
            [SchoolForm::class, 'school-form', ['preschool', 'after-school-centre', 'f-3', '4-6', '7-9', 'upper-secondary']],
            [Participants::class, 'participants', ['with-students', 'without-students']],
            [StaffRole::class, 'staff-role', ['teachers', 'preschool-staff', 'school-leaders', 'student-health', 'administration', 'all-staff']],
            [Subject::class, 'subject', ['art', 'biology', 'chemistry', 'civics', 'crafts', 'english', 'geography', 'history', 'home-economics', 'mathematics', 'modern-languages', 'mother-tongue', 'music', 'physical-education', 'physics', 'religion', 'science', 'sign-language', 'social-studies', 'swedish', 'swedish-second-language', 'technology', 'core-values', 'safety-health-study-environment']],
            [Label::class, 'label', ['digital', 'limited-seats']],
            [Organization::class, 'organization', []],
        ];
    }

    private static function createWpService(): AddAction&AddFilter&RegisterTaxonomy&__&GetOption&UpdateOption&TermExists&WpInsertTerm&WpUpdateTerm
    {
        return new class implements AddAction, AddFilter, RegisterTaxonomy, __, GetOption, UpdateOption, TermExists, WpInsertTerm, WpUpdateTerm {
            public array $addedActions         = [];
            public array $registeredTaxonomies = [];
            public array $options              = [];
            public array $existingTerms        = [];
            public array $insertedTerms        = [];
            public array $updatedTerms         = [];
            public array $addedFilters         = [];
            public int $termExistsCalls        = 0;
            public bool $insertFails           = false;

            public function addAction(string $hookName, callable $callback, int $priority = 10, int $acceptedArgs = 1): true
            {
                $this->addedActions[$hookName][] = $callback;
                return true;
            }

            public function addFilter(string $hookName, callable $callback, int $priority = 10, int $acceptedArgs = 1): true
            {
                $this->addedFilters[$hookName][] = $callback;
                return true;
            }

            public function wpUpdateTerm(int $termId, string $taxonomy, array $args = []): array|WP_Error
            {
                $this->updatedTerms[] = [$termId, $taxonomy, $args];
                return ['term_id' => $termId, 'term_taxonomy_id' => $termId];
            }

            public function registerTaxonomy(string $taxonomy, array|string $objectType, array|string $args = []): WP_Taxonomy|WP_Error
            {
                $this->registeredTaxonomies[$taxonomy] = ['objectType' => $objectType, 'args' => $args];
                return new WP_Taxonomy($taxonomy, $objectType);
            }

            public function __(string $text, string $domain = 'default'): string
            {
                return $text;
            }

            public function getOption(string $option, mixed $defaultValue = false): mixed
            {
                return $this->options[$option] ?? $defaultValue;
            }

            public function updateOption(string $option, mixed $value, bool|null $autoload = null): bool
            {
                $this->options[$option] = $value;
                return true;
            }

            public function termExists(int|string $term, string $taxonomy = '', ?int $parentTerm = null): mixed
            {
                $this->termExistsCalls++;
                return in_array($term, $this->existingTerms, true) ? ['term_id' => 1] : null;
            }

            public function wpInsertTerm(string $term, string $taxonomy, array|string $args = []): array|WP_Error
            {
                if ($this->insertFails) {
                    return new WP_Error('term_exists', 'Failed');
                }

                $this->insertedTerms[] = [$term, $taxonomy, $args];
                return ['term_id' => 2, 'term_taxonomy_id' => 2];
            }
        };
    }
}
