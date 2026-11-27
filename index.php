<html>
    <head>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        session_start();
        if(!isset($_SESSION['field'])){
            $_SESSION['field'] = [
                [' ', ' ', ' '],
                [' ', ' ', ' '],
                [' ', ' ', ' '],
            ];
        }

        $turn_i = null;
        $turn_j = null;

        if(isset($_GET['i']) && isset($_GET['j'])) {
            $turn_i = intval($_GET['i']);
            $turn_j = intval($_GET['j']);

            $_SESSION['field'][$turn_i][$turn_j] = 'x';

            $field = $_SESSION['field'];

            $moved = false;

            // 1) Бот перевіряє, чи може виграти сам (дві 'o' + вільна клітинка)
            for($i = 0; $i < 3; $i++){
                $bot_row_count = 0;
                $bot_column_count = 0;
                $row_empty = -1;
                $column_empty = -1;
                for($j = 0; $j < 3; $j++){
                    if($field[$i][$j] === 'o') {
                        $bot_row_count++;
                    }
                    if($field[$j][$i] === 'o') {
                        $bot_column_count++;
                    }
                    if($field[$i][$j] === ' ') {
                        $row_empty = $j;
                    }
                    if($field[$j][$i] === ' ') {
                        $column_empty = $j;
                    }
                }
                if(!$moved && $bot_row_count == 2 && $row_empty != -1){
                    $field[$i][$row_empty] = 'o';
                    $moved = true;
                }
                if(!$moved && $bot_column_count == 2 && $column_empty != -1){
                    $field[$column_empty][$i] = 'o';
                    $moved = true;
                }
            }

            // 2) Бот перевіряє, чи може виграти гравець (дві 'x' + вільна клітинка) і заважає
            for($i = 0; $i < 3; $i++){
                $player_row_count = 0;
                $player_column_count = 0;
                $row_empty = -1;
                $column_empty = -1;
                for($j = 0; $j < 3; $j++){
                    if($field[$i][$j] === 'x') {
                        $player_row_count++;
                    }
                    if($field[$j][$i] === 'x') {
                        $player_column_count++;
                    }
                    if($field[$i][$j] === ' ') {
                        $row_empty = $j;
                    }
                    if($field[$j][$i] === ' ') {
                        $column_empty = $j;
                    }
                }
                if(!$moved && $player_row_count == 2 && $row_empty != -1){
                    $field[$i][$row_empty] = 'o';
                    $moved = true;
                }
                if(!$moved && $player_column_count == 2 && $column_empty != -1){
                    $field[$column_empty][$i] = 'o';
                    $moved = true;
                }
            }

            // 3) Якщо ні вигравати, ні заважати не треба — хід поруч з ходом гравця
            if(!$moved){
                for($i = $turn_i - 1; $i <= $turn_i + 1; $i++) {
                    for($j = $turn_j - 1; $j <= $turn_j + 1; $j++){
                        if($i < 0 || $j < 0 || $i > 2 || $j > 2) {
                            continue;
                        }
                        if(($i !== $turn_i || $j !== $turn_j) && $field[$i][$j] === ' ') {
                            $field[$i][$j] = 'o';
                            $moved = true;
                            break 2;
                        }
                    }
                }
            }

            $_SESSION['field'] = $field;
        } else {
            $field = $_SESSION['field'];
        }
        ?>

        <table>
            <?php
            $field = $_SESSION['field'];
            for($i = 0; $i < 3; $i++) {
                echo '<tr>';
                for($j = 0; $j < 3; $j++) {
                    $cell_value = $field[$i][$j];
                    echo '<td>';
                    echo "<form method='GET'>
                        <input type='hidden' name='i' value='$i'>
                        <input type='hidden' name='j' value='$j'>
                        <input type='submit' value='$cell_value'>
                    </form>";
                    echo '</td>';
                }
                echo '</tr>';
            }
            ?>
        </table>
        <a href="/lab7/reset.php">Перезапустити гру</a>
    </body>
</html>
