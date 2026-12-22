<?php

use PHPUnit\Framework\TestCase;

class HTMLawedTest extends TestCase
{
    public function dataForImgSrcsetAttribute()
    {
        return [
            'srcset with width descriptor' => [
                '<div><img src="a.jpg" alt="image a" srcset="a.jpg 100w, b.jpg 450w" /></div>',
            ],
            'srcset with pixel ratio density' => [
                '<div><img src="a.jpg" alt="image a" srcset="a.jpg, b.jpg 1.5x,c.jpg 2x" /></div>',
                '<div><img src="a.jpg" alt="image a" srcset="a.jpg, b.jpg 1.5x, c.jpg 2x" /></div>',
            ],
            'srcset with invalid descriptor' => [
                '<div><img src="a.jpg" alt="image a" srcset=" a.jpg ,   b.jpg x2" /></div>',
                '<div><img src="a.jpg" alt="image a" srcset="a.jpg" /></div>',
            ],
            'srcset with commas in resource path' => [
                '<div><img src="a.jpg" alt="image a" srcset="a.jpg,c_120 100w,b.jpg 450w" /></div>',
                '<div><img src="a.jpg" alt="image a" srcset="a.jpg,c_120 100w, b.jpg 450w" /></div>',
            ],
        ];
    }

    /**
     * @dataProvider dataForImgSrcsetAttribute
     */
    public function testImgSrcsetAttribute($input, $expectedOutput = null)
    {
        $output = htmLawed($input);

        $this->assertSame($expectedOutput ?: $input, $output);
    }

    public function testUnicodeAttributeNameIsNotSplit()
    {
        $input = '<x-test 日本語="value">text</x-test>';

        $output = htmLawed($input);
        $this->assertSame($input, $output);
    }

    public function testMalformedCustomElementKeepsValidUtf8()
    {
        $output = htmLawed("<f-\t•>");

        $this->assertSame('<f- •=""></f->', $output);
        $this->assertSame(1, preg_match('//u', $output));
    }

    public function testPictureBlocks()
    {
        $input = '<div><picture><source srcset="a.jpg, c.jpg 405w" /><img src="z.jpg" alt="image" /></picture></div>';

        $output = htmLawed($input);
        $this->assertSame($input, $output);
    }

    public function testDetailsAllowsFlowContentAfterSummary()
    {
        $input = '<details><summary>short description</summary><p>Hidden long text</p></details>';

        $output = htmLawed($input);
        $this->assertSame($input, $output);
    }

    public function dataForSelfClosingTags()
    {
        return [
            'void element, missing trailing slash' => [
                '<div><img src="a.jpg" alt="image"></div>',
                '<div><img src="a.jpg" alt="image" /></div>',
            ],
            'void element, trailing slash' => [
                '<div><img src="a.jpg" alt="image" /></div>',
            ],
            'standard element, end tag' => [
                '<div><p>Hello world</p></div>',
            ],
            'standard element, illegal self-closing tag' => [
                '<div><p/></div>',
                '<div></div>',
            ],
            'standard element with attributes, illegal self-closing tag' => [
                '<div><p id="a" /></div>',
                '<div></div>',
            ],
            'standard element, missing end tag' => [
                '<div><p>Hello world</p>',
                '<div><p>Hello world</p></div>',
            ],
        ];
    }

    /**
     * @dataProvider dataForSelfClosingTags
     */
    public function testSelfClosingTags($input, $expectedOutput = null)
    {
        $output = htmLawed($input);

        $this->assertSame($expectedOutput ?: $input, $output);
    }
}
