<?php

declare(strict_types=1);

namespace App\Frontend\Meta;

use Lemonade\Framework\Component\Meta\Sections\AbstractMetaEntity;
use Lemonade\Framework\Component\Meta\Tag\AlternateLinkTag;
use Lemonade\Framework\Component\Meta\Tag\CharsetTag;
use Lemonade\Framework\Component\Meta\Tag\LinkTag;
use Lemonade\Framework\Component\Meta\Tag\MetaTag;
use Lemonade\Framework\Component\Meta\Tag\TitleTag;

/** Nahrazuje vychozi sekci s pevne uvedenym generatorem CMS */
final readonly class DocumentSection extends AbstractMetaEntity
{
    public function render(): string
    {
        $data = $this->data;
        $tags = [
            new CharsetTag($data->getCharset()),
            new MetaTag('viewport', $data->getViewport()),
            new TitleTag($data->getTitle()),
            new MetaTag('description', $data->getDescription()),
            new MetaTag('author', $data->getAuthor()),
        ];
        foreach ($data->getCustom() as $name => $value) {
            if (!str_contains($name, ':')) {
                $tags[] = new MetaTag($name, $value);
            }
        }
        $tags[] = new MetaTag('robots', $data->getRobots());
        $tags[] = new LinkTag('canonical', $data->getCanonical());
        foreach ($data->getAlternates() as $lang => $url) {
            $tags[] = new AlternateLinkTag($lang, $url);
        }
        return $this->renderTags($tags);
    }
}
