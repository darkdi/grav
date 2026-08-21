<?php

use Grav\Common\Page\Medium\AudioMedium;
use Grav\Common\Page\Medium\Medium;
use Grav\Common\Page\Medium\VideoMedium;

class MediaPlayerControlsListTest extends \Codeception\Test\Unit
{
    /**
     * @dataProvider mediaPlayerClasses
     */
    public function testControlsListIsAnHtmlAttribute(string $class): void
    {
        $medium = (new ReflectionClass($class))->newInstanceWithoutConstructor();

        $this->assertSame($medium, $medium->controlsList('nodownload-nofullscreen-noremoteplayback'));

        $attributes = new ReflectionProperty(Medium::class, 'attributes');
        $attributes->setAccessible(true);

        $this->assertSame(
            'nodownload nofullscreen noremoteplayback',
            $attributes->getValue($medium)['controlsList']
        );

        $query = new ReflectionProperty(Medium::class, 'medium_querystring');
        $query->setAccessible(true);

        $this->assertSame([], $query->getValue($medium));
    }

    public function mediaPlayerClasses(): array
    {
        return [
            'audio' => [AudioMedium::class],
            'video' => [VideoMedium::class],
        ];
    }
}
