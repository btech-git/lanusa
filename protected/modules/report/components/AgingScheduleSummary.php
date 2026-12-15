<?php

class AgingScheduleSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {
        $this->dataProvider->criteria->with = array(
            'saleReceiptDetails:resetScope' => array(
                'with' => array('saleReceiptHeader:resetScope'),
            ),
            'deliveryHeader:resetScope' => array(
                'with' => array(
                    'saleHeader' => array(
                        'with' => 'customer:resetScope',
                    ),
                ),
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
        $this->dataProvider->sort->attributes = array('t.date', 'customer.company');
        $this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
    }

    public function setupFilter($startDate, $endDate, $customerName) {
        $this->dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        if (!empty($customerName)) {
            $this->dataProvider->criteria->addCondition('customer.company LIKE :customer_name');
            $this->dataProvider->criteria->params[':customer_name'] = "%{$customerName}%";
        }
    }

    public function setupBranch($branch) {
        $this->dataProvider->criteria->compare('t.branch_id', $branch);
    }

    public function getGrandTotal() {
        $grandTotal = 0.00;

        foreach ($this->dataProvider->data as $data) {
            $grandTotal += $data->grandTotal;
        }

        return $grandTotal;
    }

}
