<?php

class PurchasePaymentSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {
        $this->dataProvider->criteria->with = array(
            'purchasePaymentDetails' => array(
                'with' => array(
                    'paymentType:resetScope',
                    'account:resetScope',
                ),
            ),
            'purchaseReceiptHeader' => array(
                'with' => array('supplier:resetScope'),
            ),
            'branch:resetScope',
        );

        $this->dataProvider->criteria->compare('t.is_inactive', 0);
    }

    public function setupPaging($pageSize, $currentPage) {
        $pageSize = (empty($pageSize)) ? 10 : $pageSize;
        $pageSize = ($pageSize <= 0) ? 1 : $pageSize;
        $this->dataProvider->pagination->pageSize = $pageSize;

        $currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
        $this->dataProvider->pagination->currentPage = $currentPage;
    }

    public function setupSorting() {
        $this->dataProvider->sort->attributes = array('t.date', 'supplier.company');
        $this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
    }

    public function setupFilter(array $filters) {

        $this->dataProvider->criteria->addBetweenCondition('t.date', $filters['startDate'], $filters['endDate']);
//        $this->dataProvider->criteria->compare('purchaseReceiptHeader.supplier_id', $filters['supplierId']);
        $this->dataProvider->criteria->compare('supplier.company', $filters['supplierName'], true);
        $this->dataProvider->criteria->compare('t.branch_id', $filters['branchId']);
    }

//	public function reportGrandTotal()
//	{
//		$grandTotal = 0.00;
//
//		foreach ($this->dataProvider->data as $data)
//			$grandTotal += $data->grandTotal;
//
//		return $grandTotal;
//	}
}
