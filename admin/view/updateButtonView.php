<?php
if (isset($parentEntity) && !empty($parentEntity)) {
    $entity = $parentEntity;
}
?>
<div>
    <table>
        <tr>
            <td><a href="<?=$entity->id?>?action=UPDATE"><input type="button" name="Edit" value="Edit"/></a></td>
            <td><a href="<?=$entity->id?>?action=DELETE"><input type="button" name="Delete" value="Delete"/></a></td>
        </tr>
    </table>
</div>
