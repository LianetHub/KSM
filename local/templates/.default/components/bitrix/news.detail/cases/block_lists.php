<?$elements = $block['elements'];?>
<div class="article__block">
    <div class="row">
        <div class="col-sm-2 col-4 offset-sm-2">
            <div class="article__desc">
                <?while(!empty($elements)) {
                    $row = array_shift($elements);
                    $text = $row['text'];
                    if($text == '-') {
                        echo'</div></div><div class="col-md-3 col-4"><div class="article__desc">';
                        continue;
                    }
                    $descr = array_shift($elements)['text'];
                    if($text) print "<strong>".Typo($text)."</strong> "; else print '<br/>';
                    if($descr) print Typo($descr);
                } ?>
            </div>
        </div>
    </div>
</div>