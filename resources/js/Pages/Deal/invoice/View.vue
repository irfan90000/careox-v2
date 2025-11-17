<template>
    <admin-layout>
        <div>
<!--            <section id="basic-horizontal-layouts">-->
<!--                <div class="row match-height">-->
<!--                    <div class="col-xl-9 col-12 ">-->
<!--                        <div class="card">-->
<!--                            <div class="card-header pb-0 mb-0">-->
<!--                                <div class="row">-->
<!--                                    <div class="col-10 pt-1">-->
<!--                                        <h6 class="invoice-from ">Invoice: {{ invoice.invoice_number }}</h6>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class=" pb-1">-->
<!--                                    <hr class="line"/>-->
<!--                                </div>-->
<!--                                <div class="row">-->
<!--                                    <div class="col-md-6 col-12 mb-0">-->
<!--                                        <h5 class="invoice-from">Invoice From</h5>-->
<!--                                        <h6 class="mb-0">{{ (company ? company.name : '') }}</h6>-->
<!--                                        <p class="mb-0" v-if="company.addresses.length>0">-->
<!--                                            {{ company.addresses[0].address_1 }},-->
<!--                                            {{ company.addresses[0].address_2 }} </p>-->
<!--                                        <p class="mb-0" v-if="company.addresses.length>0">-->
<!--                                            {{ company.addresses[0] ? company.addresses[0].town : '' }}</p>-->
<!--                                        <p class="mb-0" v-if="company.addresses.length>0">-->
<!--                                            {{ company.addresses[0] ? company.addresses[0].county : '' }}</p>-->
<!--                                        <p class="mb-0" v-if="company.addresses.length>0">-->
<!--                                            {{ company.addresses[0] ? company.addresses[0].postcode : '' }},-->
<!--                                            {{ company.addresses[0] ? company.addresses[0].country : '' }}</p>-->
<!--                                        <p class="mb-0">{{ company ? company.email : '' }}</p>-->
<!--                                        <p class="mb-0" v-if="company.addresses.length>0">VAT Registration No :-->
<!--                                            {{ company.addresses[0] ? company.addresses[0].vat : '' }}</p><br>-->
<!--                                    </div>-->
<!--                                    <div-->
<!--                                        class="user-profile-images col-md-4 col-12 d-flex align-items-center justify-content-center mb-2 flex-column">-->

<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="row">-->
<!--                                    <div class="col-md-6 col-12 mb-0">-->
<!--                                        <h5 class="invoice-from">Invoice To</h5>-->
<!--                                        <h6 class="mb-0">{{ (salesChannel ? salesChannel.name : '') }}</h6>-->
<!--                                        <p class="mb-0" v-if="salesChannel.addresses.length>0">-->
<!--                                            {{ salesChannel.addresses[0] ? salesChannel.addresses[0].address_1 : '' }},-->
<!--                                            {{-->
<!--                                                salesChannel.addresses[0] ? salesChannel.addresses[0].address_2 : ''-->
<!--                                            }} </p>-->
<!--                                        <p class="mb-0" v-if="salesChannel.addresses.length>0">-->
<!--                                            {{ salesChannel.addresses[0] ? salesChannel.addresses[0].town : '' }}</p>-->
<!--                                        <p class="mb-0" v-if="salesChannel.addresses.length>0">-->
<!--                                            {{ salesChannel.addresses[0] ? salesChannel.addresses[0].county : '' }}</p>-->
<!--                                        <p class="mb-0" v-if="salesChannel.addresses.length>0">-->
<!--                                            {{ salesChannel.addresses[0] ? salesChannel.addresses[0].postcode : '' }},-->
<!--                                            {{ salesChannel.addresses[0] ? salesChannel.addresses[0].country : '' }}</p>-->
<!--                                        <p class="mb-0" v-if="salesChannel.addresses.length>0">VAT Registration No :-->
<!--                                            {{ salesChannel.addresses[0] ? salesChannel.addresses[0].vat : '' }}</p><br>-->
<!--                                    </div>-->
<!--                                    <div-->
<!--                                        class="user-profile-images col-md-6 col-12 d-flex align-items-end justify-content-center mb-0 pr-5 flex-column">-->
<!--                                        <p class="mb-0"><b>INVOICE NO: </b>{{ invoice ? invoice.invoice_number : '' }}-->
<!--                                        </p>-->
<!--                                        <p class="mb-0"><b>DATE : </b>{{-->
<!--                                                formatDate(invoice ? invoice.invoice_date : '')-->
<!--                                            }}</p>-->
<!--                                        <p class="mb-0"><b>DUE DATE : </b>{{-->
<!--                                                formatDate(invoice ? invoice.due_date : '')-->
<!--                                            }}</p>-->
<!--                                        <p class="mb-0"><b>TERMS : </b>Net 14</p>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class=" pb-0">-->
<!--                                    <hr class=""/>-->
<!--                                </div>-->
<!--                                <h6 class="invoice-from mb-0">DEAl NUMBER</h6>-->
<!--                                <p class="mb-0">{{ deal.deal_number }}</p><br>-->
<!--                                <div class="row form-group pb-0 mb-0 py-0 my-0">-->
<!--                                    <div class="col-md-11 pb-0 py-0 my-0">-->
<!--                                        <h6>Invoice Items</h6>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div v-if="invoice.invoice_items.length>0" class="row py-0 my-0">-->
<!--                                    <div id="table-hover-row" class="row col-12 pr-0 ng-repeat-start">-->
<!--                                        <div class="col-12 pr-0">-->
<!--                                            <div class="card pr-0 pb-0 mb-1">-->
<!--                                                <div class="card-content">-->
<!--                                                    <div class="table-responsive">-->
<!--                                                        <table class="table table-hover truncate mb-0">-->
<!--                                                            <thead>-->
<!--                                                            <tr>-->
<!--                                                                <th class="invoice-item">Activity</th>-->
<!--                                                                <th class="invoice-item">QTY</th>-->
<!--                                                                <th class="invoice-item">RATE</th>-->
<!--                                                                <th class="invoice-item">VAT</th>-->
<!--                                                                <th class="text-center invoice-item">AMOUNT</th>-->
<!--                                                            </tr>-->
<!--                                                            </thead>-->
<!--                                                            <tbody>-->
<!--                                                            <tr v-for="invoiceItem in invoice.invoice_items"-->
<!--                                                                class="py-0 my-0">-->
<!--                                                                <td class="invoice-item">{{ invoiceItem?invoiceItem.item_name:'' }}-->
<!--                                                                </td>-->
<!--                                                                <td class="invoice-item">{{ invoiceItem?invoiceItem.quantity:'' }}-->
<!--                                                                </td>-->
<!--                                                                <td class="invoice-item">&#163 {{-->
<!--                                                                        (invoiceItem?invoiceItem.unit_price:'')-->
<!--                                                                    }}-->
<!--                                                                </td>-->
<!--                                                                <td class="invoice-item">{{ (invoiceItem?invoiceItem.vat:'') }}</td>-->
<!--                                                                <td class="text-center invoice-item">&#163{{-->
<!--                                                                        (invoiceItem?invoiceItem.total_price:'')-->
<!--                                                                    }}-->
<!--                                                                </td>-->
<!--                                                            </tr>-->
<!--                                                            <tr class="py-0 my-0">-->
<!--                                                                <td class="invoice-item"><b>Commision</b></td>-->
<!--                                                                <td class="invoice-item"></td>-->
<!--                                                                <td class="invoice-item">&#163-->
<!--                                                                    {{ (commision(invoice.invoice_items)) }}-->
<!--                                                                </td>-->
<!--                                                                <td class="invoice-item">-->
<!--                                                                </td>-->
<!--                                                                <td class="text-center invoice-item">&#163-->
<!--                                                                    {{ (commision(<invoice class="invoice_items"></invoice>)) }}-->
<!--                                                                </td>-->
<!--                                                            </tr>-->
<!--                                                            </tbody>-->
<!--                                                        </table>-->
<!--                                                    </div>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                        <div class="col-12"></div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="row form-group py-0 my-0">-->
<!--                                    <div class="col-6">-->
<!--                                    </div>-->
<!--                                    <div class="col-10 form-group text-right mb-0">-->
<!--                                        <label>INCLUDED VAT TOTAL</label>-->
<!--                                    </div>-->
<!--                                    <div class="col-2 form-group text-center text-truncate mb-0">-->
<!--                                        <p>&#163 {{ totalVat(invoice.invoice_items) }}</p>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="row form-group py-0 my-0">-->
<!--                                    <div class="col-6">-->
<!--                                    </div>-->
<!--                                    <div class="col-10 form-group text-right mb-0">-->
<!--                                        <label>TOTAL</label>-->
<!--                                    </div>-->
<!--                                    <div class="col-2 form-group text-center text-truncate mb-0">-->
<!--                                        <p>&#163 {{ (total(invoice.invoice_items)) }}</p>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="row form-group py-0 my-0 ">-->
<!--                                    <div class="col-6">-->
<!--                                    </div>-->
<!--                                    <div class="col-10 form-group text-right mb-0">-->
<!--                                        <label>BALANCE DUE</label>-->
<!--                                    </div>-->
<!--                                    <div class="col-2 form-group text-center text-truncate mb-0">-->
<!--                                        <h5><b>&#163 {{ (total(invoice.invoice_items)) }}</b></h5>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <h5 class="invoice-from mt-1">VAT SUMMARY</h5>-->
<!--                                <div v-if="invoice.invoice_items.length>0" class="row py-0 my-0">-->
<!--                                    <div id="table-hover-row" class="row col-12 pr-0 ng-repeat-start">-->
<!--                                        <div class="col-12 pr-0 mt-0.5">-->
<!--                                            <div class="card pr-0 pb-0 mb-1">-->
<!--                                                <div class="card-content">-->
<!--                                                    <div class="table-responsive">-->
<!--                                                        <table class="table table-hover truncate mb-0">-->
<!--                                                            <thead>-->
<!--                                                            <tr>-->
<!--                                                                <th class="invoice-item text-start">RATE</th>-->
<!--                                                                <th class="invoice-item text-center">VAT</th>-->
<!--                                                                <th class="invoice-item text-right net">NET</th>-->
<!--                                                            </tr>-->
<!--                                                            </thead>-->
<!--                                                            <tbody>-->
<!--                                                            <tr>-->
<!--                                                                <td class="invoice-item text-start">VAT @-->
<!--                                                                    {{ (Math.round(deal.vat)) }}%-->
<!--                                                                </td>-->
<!--                                                                <td class="invoice-item text-center">&#163-->
<!--                                                                    {{ totalVat(invoice.invoice_items) }}-->
<!--                                                                </td>-->
<!--                                                                <td class="text-right invoice-item net">-->
<!--                                                                    &#163{{-->
<!--                                                                        (Math.round(total(invoice.invoice_items)) - (totalVat(invoice.invoice_items)))-->
<!--                                                                    }}-->
<!--                                                                </td>-->
<!--                                                            </tr>-->
<!--                                                            </tbody>-->
<!--                                                        </table>-->
<!--                                                    </div>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="row mt-4">-->
<!--                                    <div class="col-md-6 offset-md-3  col-sm-8 offset-sm-2 text-center">-->
<!--                                        <p>In According to our contract we expect payment within 30 days after the goods-->
<!--                                            have been delivered. Interest rate charges of 0.028% will be applied on the-->
<!--                                            total overdue amount in the events of you falling to make payment within the-->
<!--                                            specified 30 day window</p>-->
<!--                                    </div>-->
<!--                                </div>-->

<!--                            </div>-->
<!--                            <div class="col-sm-11 d-flex justify-content-start px-0">-->
<!--                                <inertia-link :href="route('deals.show',deal.deal_number)" type="button"-->
<!--                                              class="btn btn-light-secondary mb-2 mt-2 ml-2">-->
<!--                                    Back-->
<!--                                </inertia-link>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </section>-->
<!--            <ConfirmatiomModal v-if="sweetAlert" :sweetAlert="sweetAlert" @clicked="Clicked" @deleteitem="deleteItem">-->
<!--            </ConfirmatiomModal>-->
        </div>
    </admin-layout>
</template>

<script>
import AdminLayout from "../../../Layouts/AdminLayout";
import JetInputError from ".././../../Jetstream/InputError";
import ConfirmatiomModal from "../../SweetAlert/ConfirmatiomModal";
import moment from 'moment';

export default {
    name: "View",
    props: ["invoice", "company", "salesChannel", "deal", "commissionAmount", "vatAmount"],
    components: {
        AdminLayout,
        JetInputError,
        ConfirmatiomModal,
    },
    data() {
        return {
            id: null,
            sweetAlert: false,
            itemId: "",
            controller: "",
        };
    },
    beforeMount() {
        document.title = process.env.MIX_APP_NAME + " - Invoice View Detail";
    },
    methods: {
        submit() {
        },

        Clicked() {
            this.sweetAlert = false;
        },
        formatDate(date) {
            return moment(date).format('DD/MM/YYYY')
        },
        commision(data) {
            let length = data.length;
            return (length * parseFloat(this.commissionAmount));
        },
        totalVat(data) {
            let length = data.length;
            return (length * parseFloat(this.vatAmount));
        },
        total(data) {
            let length = data.length;
            let totalCommission = length * (this.commissionAmount);
            let total = 0;
            data.forEach(element => {
                total = total + (element.total_price)
            });
            return ((total - totalCommission));
        },
        deleteItem() {
            this.sweetAlert = false;
            this.$inertia.delete(`/${this.controller}/${this.itemId}`);
        },
        confirmDelete(controller, id) {
            this.sweetAlert = true;
            this.itemId = id;
            this.controller = controller
        },
    },
};

</script>

<style scoped>
.line {
    border-top: 1px dashed #c7cfd6;
    width: 100%;
}

.error {
    margin-top: 0px !important;
}

.invoice-item {
    padding: 12px 31px;
}

.net {
    padding-right: 60px;
}

@media (max-width: 768px) {
    .net {
        padding-right: 5px;
    }
}
</style>
