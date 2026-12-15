<span id="account_div" class="row" style="background-color: #DFDFDF">
    Account
    <?php echo CHtml::dropDownlist('AccountId', $accountId, CHtml::listData($accounts, 'id', 'name'), array(
        'empty' => '-- Semua Account --'
    )); ?>
</span>