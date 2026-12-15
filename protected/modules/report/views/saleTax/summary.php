<?php
Yii::app()->clientScript->registerScript('report', '
	$("#header").addClass("hide");
	$("#mainmenu").addClass("hide");
	$(".breadcrumbs").addClass("hide");
	$("#footer").addClass("hide");

	$("#StartDate").val("' . $startDate . '");
	$("#EndDate").val("' . $endDate . '");
	$("#PageSize").val("' . $saleRecapSummary->dataProvider->pagination->pageSize . '");
	$("#CurrentPage").val("' . ($saleRecapSummary->dataProvider->pagination->getCurrentPage(false) + 1) . '");
	$("#CurrentSort").val("' . $currentSort . '");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/report.css');
?>

<div class="hide">
    <div class="form" style="text-align: center">
        <?php echo CHtml::beginForm(array(''), 'get'); ?>
        <table style="border: 1px solid">
            <thead>
                <tr>
                    <td>Cabang</td>
                    <td>Customer</td>
                    <td>Jumlah per Halaman</td>
                    <td>Halaman saat ini</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <?php echo CHtml::dropDownList('BranchId', $branchId, CHtml::listData(Branch::model()->findAll(), 'id', 'name'), array(
                            'empty' => '- Semua -',
                            'onchange' => '
                                $.ajax({
                                    type: "POST",
                                    url: "' . CController::createUrl('ajaxHtmlCustomer') . '",
                                    data: $("#BranchId").serialize(),
                                    success: function(html) {
                                        $("#customer_div").html(html);
                                    }
                                });
                            '
                        )); ?>
                    </td>
                    <td>
                        <?php echo CHtml::textField('CustomerName', $customerName); ?>
                        <?php /*$this->renderPartial('_customer', array(
                            'customers' => $customers,
                            'customerId' => $customerId
                        ));*/ ?>
                    </td>
                    <td><?php echo CHtml::textField('PageSize', '', array('size' => 3)); ?></td>
                    <td><?php echo CHtml::textField('page', '', array('size' => 3, 'id' => 'CurrentPage')); ?></td>
                </tr>
            </tbody>
        </table>
        
        <div class="row">
            Tanggal Mulai
            <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'StartDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth' => true,
                    'changeYear' => true,
                ),
                'htmlOptions' => array(
                    'readonly' => true,
                ),
            )); ?>

            Sampai
            <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'EndDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth' => true,
                    'changeYear' => true,
                ),
                'htmlOptions' => array(
                    'readonly' => true,
                ),
            )); ?>
        </div>

        <div class="row">
            <?php echo CHtml::hiddenField('sort', '', array('id' => 'CurrentSort')); ?>
        </div>

        <div class="row button">
            <?php echo CHtml::submitButton('Show', array('onclick' => '$("#CurrentSort").val(""); return true;')); ?>
            <?php echo CHtml::resetButton('Clear'); ?>
            <?php echo CHtml::submitButton('Save To Excel', array('name' => 'SaveToExcel')); ?>
        </div>

        <?php echo CHtml::endForm(); ?>

    </div>

    <hr />

    <div class="right"><?php echo ReportHelper::summaryText($saleRecapSummary->dataProvider); ?></div>
    <div class="clear"></div>
    <div class="right">
        <?php echo ReportHelper::sortText($saleRecapSummary->dataProvider->sort, array('Tanggal', 'Customer')); ?>
    </div>
    <div class="clear"></div>
</div>

<div>
    <?php $this->renderPartial('_summary', array(
        'saleRecapSummary' => $saleRecapSummary, 
        'branch' => $branch, 
        'startDate' => $startDate, 
        'endDate' => $endDate
    )); ?>
</div>

<div class="hide">
    <div class="right">
        <?php
        $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'itemCount' => $saleRecapSummary->dataProvider->pagination->itemCount,
            'pageSize' => $saleRecapSummary->dataProvider->pagination->pageSize,
            'currentPage' => $saleRecapSummary->dataProvider->pagination->getCurrentPage(false),
        ));
        ?>
    </div>
    <div class="clear"></div>
</div>