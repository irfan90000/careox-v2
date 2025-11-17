<template>
    <admin-layout>
        <div class="col-12 px-0">
            <div class="col form-group p-0">
                <inertia-link :href="route('payments.create')" class="btn btn-primary" data-repeater-create="">
                    Add Payment
                </inertia-link>
            </div>
        </div>
        <div id="table-hover-row" class="row pb-3">
            <div class="col-12">
                <div class="card-one py-0 my-0 bg-white">
                    <div class="card-content">
                        <div data-repeater-list="group-a">
                            <div>
                                <div class="top d-flex flex-wrap">
                                    <div class="action-filters flex-grow-1">
                                        <div id="DataTables_Table_0_filter" class="dataTables_filter">
                                            <div
                                                class="input-group form-group d-flex position-relative mt-1 px-2 pr-md-0">
                                                <input v-model="query.query" aria-describedby="basic-addon2"
                                                       aria-label="Search"
                                                       class="form-control border-light-gray btn-height"
                                                       placeholder="Search..." type="text"
                                                       @change="search">
                                                <div class="input-group-append">
                                                    <button class="input-group-text search-btn" @change="search">
                                                        <svg class="feather feather-search feather-16 pb-0 mb-0 mt-0"
                                                             fill="none" height="23"
                                                             stroke="currentColor" stroke-linecap="round"
                                                             stroke-linejoin="round"
                                                             stroke-width="2" viewBox="0 0 24 24"
                                                             width="23"
                                                             xmlns="http://www.w3.org/2000/svg">
                                                            <circle cx="11" cy="11" r="8"></circle>
                                                            <line x1="21" x2="16.65" y1="21" y2="16.65"></line>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="actions action-btns d-flex align-items-center sort-dropdown pl-1">
                                        <div class="dropdown w-100 pr-2 sort-dropdown2">
                                            <button aria-expanded="false" aria-haspopup="true"
                                                    class="btn border dropdown-toggle w-100" data-toggle="dropdown"
                                                    type="button">
                                                Sort
                                            </button>
                                            <div aria-labelledby=""
                                                 class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                 @click="stopPropagation">
                                                <div class="col-12 pl-2 pt-1">
                                                    <div class="d-inline-flex w-100">
                                                        <h6 class="py-0 my-0">Sort</h6>
                                                        <span class="primary pl-20 ml-2 pointer" @click="resetSort">Reset</span>
                                                    </div>
                                                    <div class="align-items-center text-base pt-1">
                                                        <p class="tag">
                                                            <input id="invoice_id" v-model="query.invoice_id"
                                                                   name="invoice_id"
                                                                   type="checkbox">
                                                            <label class="pl-1 py-0 my-0"
                                                                   for="invoice_id">Invoice</label>
                                                        </p>
                                                    </div>
                                                    <div class="align-items-center text-base pt-1">
                                                        <p class="tag">
                                                            <input id="supplier_id" v-model="query.supplier_id"
                                                                   name="supplier_id"
                                                                   type="checkbox">
                                                            <label class="pl-1 py-0 my-0"
                                                                   for="supplier_id">Supplier</label>
                                                        </p>
                                                    </div>
                                                    <div class="align-items-center text-base pt-1">
                                                        <p class="tag">
                                                            <input id="date" v-model="query.date"
                                                                   name="date"
                                                                   type="checkbox">
                                                            <label class="pl-1 py-0 my-0"
                                                                   for="date">Date</label>
                                                        </p>
                                                    </div>
                                                    <div class="align-items-center text-base pt-1">
                                                        <p class="tag">
                                                            <input id="currency" v-model="query.currency"
                                                                   name="currency"
                                                                   type="checkbox">
                                                            <label class="pl-1 py-0 my-0"
                                                                   for="currency">Currency</label>
                                                        </p>
                                                    </div>
                                                    <div class="align-items-center text-base pt-1">
                                                        <p class="tag">
                                                            <input id="amount" v-model="query.total_gbp"
                                                                   name="amount"
                                                                   type="checkbox">
                                                            <label class="pl-1 py-0 my-0" for="amount">Amount</label>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="dropdown-divider py-0 my-0"></div>
                                                <div class="col-12 pl-2 d-inline-flex">
                                                    <p class="pt-1">
                                                        <button id="asce"
                                                                class=" btn btn-sm btn-primary font-small font-weight-normal stock-order"
                                                                type="button"
                                                                @click="sort('asc')">
                                                            Asc
                                                        </button>
                                                    </p>
                                                    <p class="pt-1 pl-3">
                                                        <button id="desc"
                                                                class=" btn btn-sm btn-light-secondary font-small font-weight-normal stock-order"
                                                                type="button"
                                                                @click="sort('desc')">
                                                            Desc
                                                        </button>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                <tr class="truncate">
                                    <th class="text-left">Invoice</th>
                                    <th class="text-left">Supplier</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-left">Currency</th>
                                    <th class="text-right">Total</th>
                                    <th class="text-left"></th>
                                    <th class="text-center"></th>
                                    <th class=""></th>
                                </tr>
                                </thead>
                                <tbody class="truncate">
                                <tr v-for="payment in payments.data">
                                    <td class="text-left">{{ payment.invoice?payment.invoice.invoice_number:'' }}</td>
                                    <td class="text-left">{{ payment.supplier.name }}</td>
                                    <td class="text-center">{{ formatDate(payment.payment_date) }}</td>
                                    <td class="text-truncate" v-if="payment.currencies">{{ payment.currencies?payment.currencies.from_to:'' }}</td>
                                    <td class="text-truncate" v-if="payment.currencytype">{{ payment.currencytype?payment.currencytype.value:'' }}</td>
                                    <td class="text-right">{{ payment.payee_total }}</td>
                                    <td class="text-truncate"></td>
                                    <td class="text-truncate"></td>
                                    <td class="text-right">
                                        <div class="d-inline-block col-md-2 col-4 custom-padding-right action">
                                            <div class="dropdown dropleft">
                                                   <span id="dropdownMenuButton"
                                                         aria-expanded="false" aria-haspopup="true"
                                                         class="badge-circle badge-circle-light-secondary ml-auto "
                                                         data-toggle="dropdown">
                                                      <svg id="bi-three-dots" class="bi bi-three-dots"
                                                           fill="currentColor"
                                                           height="20"
                                                           type="button" viewBox="0 0 16 16" width="20"
                                                           xmlns=http://www.w3.org/2000/svg>
                                                        <path
                                                            d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
                                                      </svg>
                                                    </span>
                                                <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                                                    <div class="container">
                                                        <div class="row custom-popover popover-max">
                                                            <div class="col-12 p-0 m-0">
                                                                <div class="d-flex flex-column px-1">
                                                                    <div class="d-flex mb-1 mt-1">
                                                                        <inertia-link
                                                                            :href="route('payments.edit',payment.id)">
                                                                          <span
                                                                              class="badge-circle badge-circle-light-secondary action ">
                                                                            <i class="bx bx-edit font-medium-1 align-items-center mx-1"></i>
                                                                          </span>
                                                                        </inertia-link>
                                                                        <p class=" ml-1 small action-text mb-0 ">Edit
                                                                            Payment</p>
                                                                    </div>
                                                                    <div class="d-flex">
                                                                        <button v-on:click="confirmDelete(payment.id)">
                                                                          <span
                                                                              class="badge-circle badge-circle-light-secondary">
                                                                            <i class="bx bx-trash font-medium-1 align-items-center mx-1"></i>
                                                                          </span>
                                                                        </button>
                                                                        <p id="delete_icon"
                                                                           class="ml-1 small action-text mb-0">Delete
                                                                            Payment</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <ConfirmatiomModal v-if="sweetAlert" :sweetAlert="sweetAlert" @clicked="Clicked"
                               @deleteitem="deleteItem"></ConfirmatiomModal>
            <div class="col-12 ">
                <pagination :links="payments.links" class="float-right"></pagination>
            </div>
        </div>
    </admin-layout>
</template>

<script>
import moment from 'moment';
import AdminLayout from "../../Layouts/AdminLayout";
import Button from "../../Jetstream/Button"
import Pagination from "../../admin/Pagination";
import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";

export default {

    name: "index",
    props: ['errors', 'payments', 'params', 'totalpayment', 'totalamount', 'totalsupplier'],
    components: {
        Button,
        AdminLayout,
        Pagination,
        ConfirmatiomModal,
    },
    data() {
        return {
            query: {
                query: '',
                id: false,
                name: false,
                enable: false,
                disable: false,
                direction: null
            },
            sweetAlert: false,
            itemId: '',
            searchItem: false
        }
    },
    beforeMount() {
        document.title = process.env.MIX_APP_NAME + " - payments";
    },
    mounted() {
        if (this.params) {
            let params = Object.keys(this.params);
            for (let i of params) {
                Object.assign(this.query, {[i]: this.params[i]});
            }
        }
    },
    methods: {
        formatDate(date) {
            return moment(date).format('DD/MM/YYYY')
        },
        resetQuery() {
            this.query = {}
            this.loadData()
        },
        Clicked() {
            this.sweetAlert = false
        },
        deleteItem() {
            this.sweetAlert = false
            this.$inertia.delete(`/erp/payments/${this.itemId}`)
        },
        confirmDelete(id) {
            this.sweetAlert = true;
            this.itemId = id;
        },
        stopPropagation(e) {
            e.stopPropagation();
        },

        resetSort(e) {
            this.query = {};
            this.query.direction = '';
            this.query.id = '';
            this.query.supplier_id = '';
            this.query.customer_id = '';
            this.query.account_id = '';
            this.query.payment_method = '';
            this.query.transaction_id = '';
            this.query.amonut = '';
            this.loadData();
        },
        resetFilter() {
            this.query = {};
            this.query.id = '';
            this.query.company_id = '';
            this.query.customer_id = '';
            this.query.account_id = '';
            this.query.payment_method = '';
            this.query.transaction_id = '';
            this.query.amonut = '';
            this.loadData();
        },
        search() {
            this.searchItem = true;
            this.loadData()
        },
        filter() {
            this.loadData();
        },
        sort(direction) {
            this.query.direction = direction;
            this.loadData();
        },
        loadData() {
            let query = {};
            for (let item in this.query) {
                if (this.query[item]) {
                    Object.assign(query, {[item]: this.query[item]})
                }
            }
            this.$inertia.visit(route('payments.index'), {
                method: 'get',
                data: {
                    ...query
                }
            })
        },
    }
}
</script>

<style scoped>

.action {
    margin-right: 4px !important;
}

.card {
    border: 1px solid #d2d6dc;
    border-radius: 0px !important;
}

#bi-three-dots {
    transform: rotate(90deg);
}

.card-one {
    border: 1px solid #d2d6dc;
    border-bottom: 0px;
}

table thead th {
    vertical-align: bottom;
    border-bottom: 1px solid #d2d6dc;
}

.custom-dropdown {
    margin-top: 0.5rem !important;
}

@media (max-width: 575.98px) {

    .filter-container {
        width: 100% !important;
        padding-right: 22px !important;
        padding-left: 11px !important;
    }

    .filter-dropdown {
        width: 100% !important;
        padding-right: 0px !important;
        padding-left: 11px !important;
    }

    .sort-dropdown {
        width: 100% !important;
        padding-left: 11px !important;
        padding-right: 0px !important;
        padding-top: 15px !important;
    }
}
</style>
