<?php $manualRateAllowed = in_array((int)$getRate->group_id, array(4, 10), true); ?>
<input type="text" onkeypress="return isNumberKey(event)" value="<?php echo html_escape($getRate->charge_amount); ?>" name="rate" id="rate" placeholder="rate" class="form-control input-sm" style="width: 100%;" required <?php echo $manualRateAllowed ? '' : 'readonly="readonly"'; ?>>
<input type="hidden" name="bill_name" id="bill_name" value="<?php echo html_escape($getRate->particular_name); ?>">
<input type="hidden" name="item_group_id" id="item_group_id" value="<?php echo (int)$getRate->group_id; ?>">
