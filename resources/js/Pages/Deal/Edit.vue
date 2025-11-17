<template>
    <admin-layout>
        <div>
            <section id="basic-horizontal-layouts">
                <div class="row match-height">
                    <div class="col-md-9 col-12">
                        <div class="card">
                            <div class="card-header pb-0 mb-0">
                                <h4 class="card-title" v-if="deals">Edit Deal</h4>
                                <h4 class="card-title" v-else>Add Deal</h4>
                            </div>
                            <div class="px-2 pb-1">
                                <hr class="line"/>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    <form @submit.prevent="submit" class="form form-horizontal">
                                        <div class="form-body">
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Channel Name *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <select
                                                        class="form-select"
                                                        v-model="form.channel_name"
                                                        name="channel_name"
                                                        v-if="channelTitles?.length > 0"
                                                    >
                                                        <option value=""></option>
                                                        <option
                                                            v-for="channelTitle in channelTitles"
                                                            :value="channelTitle.name"
                                                        >
                                                            {{ channelTitle.name }}
                                                        </option>
                                                    </select>
                                                    <ErrorComponent input="channel_name"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Deal# *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input
                                                        type="text"
                                                        id="deal_number"
                                                        v-model="form.deal_number"
                                                        class="form-control"
                                                        name="deal_number"
                                                    />
                                                    <ErrorComponent input="deal_number"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Deal Type</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input
                                                        type="text"
                                                        id="deal_type"
                                                        v-model="form.deal_type"
                                                        class="form-control"
                                                        name="deal_type"
                                                    />
                                                    <ErrorComponent input="deal_type"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Email</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input
                                                        type="email"
                                                        id="email"
                                                        v-model="form.email"
                                                        class="form-control"
                                                        name="email"
                                                    />
                                                    <ErrorComponent input="email"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Address</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input
                                                        type="text"
                                                        id="address"
                                                        v-model="form.address"
                                                        class="form-control"
                                                        name="address"
                                                    />
                                                    <ErrorComponent input="address"></ErrorComponent>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-3">
                                                <label>Deal Title</label>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <input
                                                    type="text"
                                                    id="deal_title"
                                                    v-model="form.deal_title"
                                                    class="form-control"
                                                    name="deal_title"
                                                />
                                                <ErrorComponent input="deal_title"></ErrorComponent>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-3">
                                                <label>Account Manager</label>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <input
                                                    type="text"
                                                    id="account_manager"
                                                    v-model="form.account_manager"
                                                    class="form-control"
                                                    name="account_manager"
                                                />
                                                <ErrorComponent
                                                    input="account_manager"
                                                ></ErrorComponent>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-3">
                                                <label>Category</label>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <input
                                                    type="text"
                                                    id="category"
                                                    v-model="form.category"
                                                    class="form-control"
                                                    name="category"
                                                />
                                                <ErrorComponent input="category"></ErrorComponent>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-3">
                                                <label>Sub-category</label>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <input
                                                    type="text"
                                                    id="subcategory"
                                                    v-model="form.subcategory"
                                                    class="form-control"
                                                    name="subcategory"
                                                />
                                                <ErrorComponent input="subcategory"></ErrorComponent>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-3">
                                                <label>Gross Revenue</label>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <input
                                                    type="text"
                                                    id="gross_revenue"
                                                    v-model="form.gross_revenue"
                                                    class="form-control"
                                                    name="gross_revenue"
                                                />
                                                <ErrorComponent input="gross_revenue"></ErrorComponent>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-3">
                                                <label>Redeemed Units</label>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <input
                                                    type="text"
                                                    id="redeemed_units"
                                                    v-model="form.redeemed_units"
                                                    class="form-control"
                                                    name="redeemed_units"
                                                />
                                                <ErrorComponent input="redeemed_units"></ErrorComponent>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-3">
                                                <label>Refunded Units</label>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <input
                                                    type="text"
                                                    id="refunded_units"
                                                    v-model="form.refunded_units"
                                                    class="form-control"
                                                    name="refunded_units"
                                                />
                                                <ErrorComponent input="refunded_units"></ErrorComponent>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-3">
                                                <label>Refunded Rate</label>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <input
                                                    type="text"
                                                    id="refund_rate"
                                                    v-model="form.refund_rate"
                                                    class="form-control"
                                                    name="refund_rate"
                                                />
                                                <ErrorComponent input="refund_rate"></ErrorComponent>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-3">
                                                <label>AUV</label>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <input
                                                    type="text"
                                                    id="auv"
                                                    v-model="form.auv"
                                                    class="form-control"
                                                    name="auv"
                                                />
                                                <ErrorComponent input="auv"></ErrorComponent>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-3">
                                                <label>Signed By Supplier Name</label>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <input
                                                    type="text"
                                                    id="signed_by_supplier_name"
                                                    v-model="form.signed_by_supplier_name"
                                                    class="form-control"
                                                    name="signed_by_supplier_name"
                                                />
                                                <ErrorComponent
                                                    input="signed_by_supplier_name"
                                                ></ErrorComponent>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-3">
                                                <label>Signed By Customer Name</label>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <input
                                                    type="text"
                                                    id="signed_by_customer_name"
                                                    v-model="form.signed_by_customer_name"
                                                    class="form-control"
                                                    name="signed_by_customer_name"
                                                />
                                                <ErrorComponent
                                                    input="signed_by_customer_name"
                                                ></ErrorComponent>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-3">
                                                <label>Contract Signed Date *</label>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <input
                                                    type="date"
                                                    id="contract_signed_at"
                                                    v-model="form.contract_signed_at"
                                                    class="form-control"
                                                    name="contract_signed_at"
                                                />
                                                <ErrorComponent
                                                    input="contract_signed_at"
                                                ></ErrorComponent>
                                            </div>
                                        </div>
                                        <div class="row form-group pb-0 mb-0 py-0 my-0">
                                            <div class="col-md-11 pb-0 py-0 my-0">
                                                <label>Deal Item *</label>
                                            </div>
                                            <div class="col-md-1 pb-0 form-group py-0 my-0">
                                                <div class="col form-group pr-0 pb-0.5">
                          <span class="d-inline-flex align-items-center">
                            <span
                                class="d-inline-flex align-items-center"
                                data-target="#addItem"
                                data-toggle="modal"
                                @click="addDealItem()"
                            >
                              <span
                                  class="
                                  badge-circle badge-circle-light-secondary
                                  bg-white
                                "
                              >
                                <i
                                    class="
                                    bx
                                    bxs-plus-circle
                                    pt-0
                                    primary
                                    float-right
                                    add-btn
                                    font-large-1
                                  "
                                ></i>
                              </span>
                            </span>
                          </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row py-0 my-0">
                                            <div
                                                id="table-hover-row"
                                                class="row col-12 pr-0 ng-repeat-start"
                                            >
                                                <div class="col-12 pr-0">
                                                    <div class="card pr-0 pb-0 mb-1">
                                                        <div class="card-content">
                                                            <div class="table-responsive">
                                                                <table class="table table-hover truncate mb-0">
                                                                    <thead>
                                                                    <tr>
                                                                        <th>Product</th>
                                                                        <th class="text-left">Product Title</th>
                                                                        <th class="text-right">Product Code</th>
                                                                        <th class="text-right"></th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <tr
                                                                        v-for="item in this.dealItems"
                                                                        class="py-0 my-0"
                                                                    >
                                                                        <td>
                                                                            {{
                                                                                item.product
                                                                                    ? item.product.name
                                                                                    : item.product_name
                                                                            }}
                                                                        </td>
                                                                        <td class="text-left">
                                                                            {{ item.product_title }}
                                                                        </td>
                                                                        <td class="text-right">
                                                                            {{ item.product_code }}
                                                                        </td>
                                                                        <td class="text-right">
                                        <span
                                            class="
                                            d-inline-flex
                                            align-items-center
                                          "
                                            data-target="#addItem"
                                            data-toggle="modal"
                                            v-on:click="editDealItem(item.id)"
                                        >
                                          <span
                                              class="
                                              badge-circle
                                              badge-circle-light-secondary
                                            "
                                          >
                                            <i
                                                class="
                                                bx bx-edit
                                                font-medium-1
                                                align-items-center
                                                text-left
                                              "
                                            ></i>
                                          </span>
                                        </span>
                                                                            <span
                                                                                class="
                                            d-inline-flex
                                            align-items-center
                                            ml-0.5
                                          "
                                                                                v-on:click="
                                            deleteDealProduct(item.id)
                                          "
                                                                            >
                                          <span
                                              class="
                                              badge-circle
                                              badge-circle-light-secondary
                                            "
                                          >
                                            <i
                                                class="
                                                bx bx-trash
                                                font-medium-1
                                                text-center
                                              "
                                            ></i>
                                          </span>
                                        </span>
                                                                        </td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12"></div>
                                            </div>
                                        </div>
                                        <div class="row form-group pb-0 mb-0 py-0 my-0">
                                            <div class="col-md-11 pb-0 py-0 my-0">
                                                <label>Deal Item Rates *</label>
                                            </div>
                                            <div class="col-md-1 pb-0 form-group py-0 my-0">
                                                <div class="col form-group pr-0 pb-0.5">
                          <span class="d-inline-flex align-items-center">
                            <span
                                class="d-inline-flex align-items-center"
                                data-target="#addItemRates"
                                data-toggle="modal"
                                @click="addDealItemRate()"
                            >
                              <span
                                  class="
                                  badge-circle badge-circle-light-secondary
                                  bg-white
                                "
                              >
                                <i
                                    class="
                                    bx
                                    bxs-plus-circle
                                    pt-0
                                    primary
                                    float-right
                                    add-btn
                                    font-large-1
                                  "
                                ></i>
                              </span>
                            </span>
                          </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row py-0 my-0">
                                            <div id="" class="row col-12 pr-0 ng-repeat-start">
                                                <div class="col-12 pr-0">
                                                    <div class="card pr-0 pb-0 mb-1">
                                                        <div class="card-content">
                                                            <div class="table-responsive">
                                                                <table class="table table-hover truncate mb-0">
                                                                    <thead>
                                                                    <tr>
                                                                        <th class="">Product</th>
                                                                        <th class="">Deal Price</th>
                                                                        <th class="text-center">
                                                                            Plateform Fee%
                                                                        </th>
                                                                        <th class="text-center">
                                                                            Standard Postage Fee%
                                                                        </th>
                                                                        <th class="text-center">
                                                                            Highlands Postage Fee%
                                                                        </th>
                                                                        <th class="text-center">
                                                                            Market Fee Percentage Rate
                                                                        </th>
                                                                        <th class="text-center">
                                                                            Standard Incremental Unit Fee
                                                                        </th>
                                                                        <th class="text-left">Deal Capacity</th>
                                                                        <th class="text-right"></th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <tr
                                                                        v-for="rate in this.dealItemsRate"
                                                                        class="py-0 my-0"
                                                                    >
                                                                        <td>{{
                                                                                rate.dealProduct
                                                                                    ? rate.dealProduct
                                                                                    : rate.product_name
                                                                                    ? rate.product_name.name
                                                                                    : ""
                                                                            }}
                                                                        </td>
                                                                        <td>{{ rate.deal_price }}</td>
                                                                        <td class="text-center">
                                                                            {{ rate.plateform_fee }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{ rate ? rate.standard_postage : '' }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{ rate ? rate.highlands_postage : '' }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{
                                                                                rate ? rate.market_fee_percentage_rate : ''
                                                                            }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{
                                                                                rate ? rate.standard_incremental_unit_fee : ''
                                                                            }}
                                                                        </td>
                                                                        <td>{{ rate.deal_cap }}</td>
                                                                        <td class="text-right">
                                        <span
                                            class="
                                            d-inline-flex
                                            align-items-center
                                          "
                                            data-target="#addItemRates"
                                            data-toggle="modal"
                                            v-on:click="editDealItemRate(rate.id)"
                                        >
                                          <span
                                              class="
                                              badge-circle
                                              badge-circle-light-secondary
                                            "
                                          >
                                            <i
                                                class="
                                                bx bx-edit
                                                font-medium-1
                                                align-items-center
                                                text-left
                                              "
                                            ></i>
                                          </span>
                                        </span>
                                                                            <span
                                                                                class="
                                            d-inline-flex
                                            align-items-center
                                            ml-0.5
                                          "
                                                                                v-on:click="
                                            deleteDealItemRate(rate.id)
                                          "
                                                                            >
                                          <span
                                              class="
                                              badge-circle
                                              badge-circle-light-secondary
                                            "
                                          >
                                            <i
                                                class="
                                                bx bx-trash
                                                font-medium-1
                                                text-center
                                              "
                                            ></i>
                                          </span>
                                        </span>
                                                                        </td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12"></div>
                                            </div>
                                        </div>

                                        <div class="row form-group pb-0 mb-0 py-0 my-0">
                                            <div class="col-md-11 pb-0 py-0 my-0">
                                                <label>Deal Documents *</label>
                                            </div>
                                            <div class="col-md-1 pb-0 form-group py-0 my-0">
                                                <div class="col form-group pr-0 pb-0.5">
                          <span class="d-inline-flex align-items-center">
                            <span
                                class="d-inline-flex align-items-center"
                                data-target="#addDocuments"
                                data-toggle="modal"
                                @click="addDealDocument()"
                            >
                              <span
                                  class="
                                  badge-circle badge-circle-light-secondary
                                  bg-white
                                "
                              >
                                <i
                                    class="
                                    bx
                                    bxs-plus-circle
                                    pt-0
                                    primary
                                    float-right
                                    add-btn
                                    font-large-1
                                  "
                                ></i>
                              </span>
                            </span>
                          </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row py-0 my-0">
                                            <div
                                                id="table-hover-row"
                                                class="row col-12 pr-0 ng-repeat-start"
                                            >
                                                <div class="col-12 pr-0">
                                                    <div class="card pr-0 pb-0 mb-1">
                                                        <div class="card-content">
                                                            <div class="table-responsive">
                                                                <table class="table table-hover truncate mb-0">
                                                                    <thead>
                                                                    <tr>
                                                                        <th class="text-left">Title</th>
                                                                        <th class="text-left">Name</th>
                                                                        <th class="text-left">Description</th>
                                                                        <th class="text-right"></th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <tr v-for="doc in this.dealDocs" class="py-0 my-0">
                                                                        <td>
                                                                            {{
                                                                                doc.title
                                                                            }}
                                                                        </td>
                                                                        <td class="text-left">
                                                                            {{
                                                                                (doc.file).substring(23)
                                                                            }}
                                                                        </td>
                                                                        <td class="text-left">
                                                                            {{ doc.description }}
                                                                        </td>
                                                                        <td class="text-right">
                                        <span class="d-inline-flex
                                            align-items-center"
                                              data-target="#addDocuments"
                                              data-toggle="modal"
                                              v-on:click="editDealDoc(doc.id)">
                                          <span class="
                                              badge-circle
                                              badge-circle-light-secondary">
                                            <i class="bx bx-edit
                                                font-medium-1
                                                align-items-center
                                                text-left"></i>
                                          </span>
                                        </span>
                                                                            <span
                                                                                class="
                                            d-inline-flex
                                            align-items-center
                                            ml-0.5
                                          "
                                                                                v-on:click="
                                            deleteDealDoc(doc.id)
                                          "
                                                                            >
                                          <span
                                              class="
                                              badge-circle
                                              badge-circle-light-secondary
                                            "
                                          >
                                            <i
                                                class="
                                                bx bx-trash
                                                font-medium-1
                                                text-center
                                              "
                                            ></i>
                                          </span>
                                        </span>
                                                                        </td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12"></div>
                                            </div>
                                        </div>


                                        <div class="col-sm-11 d-flex justify-content-start px-0">
                                            <button type="submit" class="btn btn-primary mr-1 mb-1">
                                                Save
                                            </button>
                                            <inertia-link
                                                :href="route('deals.index')"
                                                type="button"
                                                class="btn btn-light-secondary mr-1 mb-1"
                                            >
                                                Back
                                            </inertia-link>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div
            id="addItem"
            aria-hidden="true"
            aria-labelledby="myModalLabel33"
            class="modal fade text-left"
            role="dialog"
            tabindex="-1"
        >
            <div
                class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
                role="document"
            >
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title font-weight-bold">Deal Product Items</h4>
                        <button
                            aria-label="Close"
                            class="close"
                            data-dismiss="modal"
                            type="button"
                        >
                            <i class="bx bx-x"></i>
                        </button>
                    </div>
                    <form class="form form-horizontal">
                        <div class="modal-body mb-1">
                            <div class="form-group py-0 my-0 mb-1">
                                <label>Product</label>
                                <div class="col-md-12 form-group ml-0 pl-0">
                                    <select
                                        class="form-select"
                                        v-model="form1.product_id"
                                        name="product_id"
                                    >
                                        <option value="">Select Item Name</option>
                                        <option v-for="product in products" :value="product.id">
                                            {{ product.name }}
                                        </option>
                                    </select>
                                    <ErrorComponent input="product_id"></ErrorComponent>
                                </div>
                            </div>
                            <div class="form-group py-0 my-0">
                                <label>Product Title *</label>
                                <input
                                    id="product_title"
                                    v-model="form1.product_title"
                                    class="form-control"
                                    name="product_title"
                                    placeholder="Enter product title"
                                    type="text"
                                />
                            </div>
                            <div class="form-group py-0 my-0">
                                <label>Product Code</label>
                                <input
                                    id="product_code"
                                    v-model="form1.product_code"
                                    class="form-control"
                                    name="product_code"
                                    placeholder="Enter product title"
                                    type="text"
                                />
                            </div>
                            <div class="form-group py-0 my-0 pt-1">
                                <label>Link</label>
                                <input
                                    id="link"
                                    v-model="form1.link"
                                    class="form-control"
                                    name="link"
                                    type="url"
                                    placeholder="www.xyz.com"
                                    required="required"
                                />
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button
                                id="modal-hide"
                                class="btn btn-light-secondary"
                                data-dismiss="modal"
                                type="button"
                            >
                                <i ref="closeModall" class="bx bx-x d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Close</span>
                            </button>
                            <button
                                class="btn btn-primary ml-1"
                                data-dismiss="modal"
                                type="button"
                                @click="create(form1.id)"
                            >
                                <i class="bx bx-check d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Add</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div
            id="addItemRates"
            aria-hidden="true"
            aria-labelledby="myModalLabel33"
            class="modal fade text-left"
            role="dialog"
            tabindex="-1"
        >
            <div
                class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
                role="document"
            >
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 id="myModalLabel33" class="modal-title font-weight-bold">
                            Deal Product Items
                        </h4>
                        <button
                            aria-label="Close"
                            class="close"
                            data-dismiss="modal"
                            type="button"
                        >
                            <i class="bx bx-x"></i>
                        </button>
                    </div>
                    <form class="form form-horizontal">
                        <div class="modal-body mb-1" id="modal-body-sec">
                            <div class="form-group py-0 my-0 mb-1">
                                <label>Product</label>
                                <div class="col-md-12 form-group ml-0 pl-0">
                                    <select
                                        class="form-select"
                                        v-model="form2.product_id"
                                        name="product_id"
                                    >
                                        <option value="">Select Item Name</option>
                                        <option
                                            v-for="dealItem in this.dealItems"
                                            :value="
                        dealItem.product
                          ? dealItem.product.id
                          : dealItem.product_id
                      "
                                        >
                                            {{
                                                dealItem.product
                                                    ? dealItem.product.name
                                                    : dealItem.product_name
                                            }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group py-0 my-0 mb-1">
                                <label>Deal Price*</label>
                                <div class="col-md-12 form-group p-0">
                                    <div class="col-md-12 form-group pl-0">
                                        <input
                                            type="text"
                                            id="deal_price"
                                            v-model="form2.deal_price"
                                            class="form-control"
                                            name="deal_price"
                                        />
                                        <ErrorComponent input="deal_price"></ErrorComponent>
                                    </div>
                                    <ErrorComponent input="deal_price"></ErrorComponent>
                                </div>
                            </div>
                            <div class="form-group py-0 my-0 mb-1">
                                <label>Deal Cap*</label>
                                <div class="col-md-12 form-group p-0">
                                    <div class="col-md-12 form-group pl-0">
                                        <input
                                            type="text"
                                            id="deal_cap"
                                            v-model="form2.deal_cap"
                                            class="form-control"
                                            name="deal_cap"
                                        />
                                        <ErrorComponent input="deal_cap"></ErrorComponent>
                                    </div>
                                    <ErrorComponent input="deal_cap"></ErrorComponent>
                                </div>
                            </div>
                            <div class="form-group py-0 my-0">
                                <label>Plateform Fee*</label>
                                <div class="col-md-12 form-group ml-0 pl-0">
                                    <input
                                        type="text"
                                        id="plateform_fee"
                                        v-model="form2.plateform_fee"
                                        class="form-control"
                                        name="plateform_fee"
                                    />
                                    <ErrorComponent input="plateform_fee"></ErrorComponent>
                                </div>
                            </div>
                            <div class="form-group py-0 my-0">
                                <label>Standard Postage*</label>
                                <div class="col-md-12 form-group ml-0 pl-0">
                                    <input
                                        type="text"
                                        id="standard_postage"
                                        v-model="form2.standard_postage"
                                        class="form-control"
                                        name="standard_postage"
                                    />
                                    <ErrorComponent input="standard_postage"></ErrorComponent>
                                </div>
                            </div>
                            <div class="form-group py-0 my-0">
                                <label>Highlands Postage*</label>
                                <div class="col-md-12 form-group ml-0 pl-0">
                                    <input
                                        type="text"
                                        id="highlands_postage"
                                        v-model="form2.highlands_postage"
                                        class="form-control"
                                        name="highlands_postage"
                                    />
                                    <ErrorComponent input="highlands_postage"></ErrorComponent>
                                </div>
                            </div>
                            <div class="form-group py-0 my-0">
                                <label>Market Fee Percentage Rate</label>
                                <div class="col-md-12 form-group ml-0 pl-0">
                                    <input
                                        type="text"
                                        id="market_fee_percentage_rate"
                                        v-model="form2.market_fee_percentage_rate"
                                        class="form-control"
                                        name="market_fee_percentage_rate"
                                    />
                                    <ErrorComponent input="market_fee_percentage_rate"></ErrorComponent>
                                </div>
                            </div>
                            <div class="form-group py-0 my-0">
                                <label>Standard Incremental Unit Fee</label>
                                <div class="col-md-12 form-group ml-0 pl-0">
                                    <input
                                        type="text"
                                        id="standard_incremental_unit_fee"
                                        v-model="form2.standard_incremental_unit_fee"
                                        class="form-control"
                                        name="standard_incremental_unit_fee"
                                    />
                                    <ErrorComponent input="standard_incremental_unit_fee"></ErrorComponent>
                                </div>
                            </div>
                            <div class="form-group py-0 my-0">
                                <label>Start Date</label>
                                <div class="col-md-12 form-group ml-0 pl-0">
                                    <input
                                        type="date"
                                        id="start_date"
                                        v-model="form2.start_date"
                                        class="form-control"
                                        name="start_date"
                                    />
                                    <ErrorComponent input="start_date"></ErrorComponent>
                                </div>
                            </div>
                            <div class="form-group py-0 my-0">
                                <label>End Date</label>
                                <div class="col-md-12 form-group ml-0 pl-0">
                                    <input
                                        type="date"
                                        id="end_date"
                                        v-model="form2.end_date"
                                        class="form-control"
                                        name="end_date"
                                    />
                                    <ErrorComponent input="end_date"></ErrorComponent>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button
                                id="modal-hide"
                                class="btn btn-light-secondary"
                                data-dismiss="modal"
                                type="button"
                            >
                                <i ref="closeModall" class="bx bx-x d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Close</span>
                            </button>
                            <button
                                class="btn btn-primary ml-1"
                                data-dismiss="modal"
                                type="button"
                                @click="createRate(form2.id)">
                                <i class="bx bx-check d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Add</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div
            id="addDocuments"
            aria-hidden="true"
            aria-labelledby="myModalLabel313"
            class="modal fade text-left"
            role="dialog"
            tabindex="-1">
            <div
                class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
                role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title font-weight-bold">Deal Documents</h4>
                        <button
                            aria-label="Close"
                            class="close"
                            data-dismiss="modal"
                            type="button"
                        >
                            <i class="bx bx-x"></i>
                        </button>
                    </div>
                    <form class="form form-horizontal">
                        <div class="modal-body mb-1">
                            <div class="form-group py-0 my-0">
                                <label>Title*</label>
                                <div class="col-md-12 form-group pl-0 ml-0">
                                    <input
                                        type="text"
                                        id="title"
                                        class="form-control"
                                        name="title"
                                        v-model="form3.title"
                                    />
                                    <ErrorComponent input="title"></ErrorComponent>
                                </div>
                            </div>

                            <div class="form-group py-0 my-0">
                                <div class="col-md-12 form-group pl-0 ml-0">
                                    <input type="file" id="file" name="file" multiple
                                           @input="form3.file = $event.target.files">
                                    <ErrorComponent input="file"></ErrorComponent>

                                </div>
                            </div>

                            <div class="form-group py-0 my-0">
                                <label>Description</label>
                                <div class="col-md-12 form-group pl-0 ml-0 mr-0 pr-0">
                  <textarea
                      class="form-control"
                      id="description"
                      name="description"
                      v-model="form3.description"
                      rows="3"
                      placeholder="Add Description"
                  >
                  </textarea>
                                    <ErrorComponent input="description"></ErrorComponent>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button
                                id="modal-hide"
                                class="btn btn-light-secondary"
                                data-dismiss="modal"
                                type="button"
                            >
                                <i ref="closeModall" class="bx bx-x d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Close</span>
                            </button>
                            <button
                                class="btn btn-primary ml-1"
                                data-dismiss="modal"
                                type="button"
                                @click="createDocuments(form3.id)"
                            >
                                <i class="bx bx-check d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Add</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </admin-layout>
</template>
<script>
import AdminLayout from "../../Layouts/AdminLayout";
import Label from "../../Jetstream/Label";
import JetInputError from "./../../Jetstream/InputError";
import {useForm} from "@inertiajs/inertia-vue3";
import ErrorComponent from "../../components/ErrorComponent";

export default {
    name: "Create",
    props: ["deals", "errors", "productTitles", "channelTitles", "products"],

    components: {
        Label,
        AdminLayout,
        JetInputError,
        ErrorComponent,
    },
    setup() {
        const form = useForm({
            deal_type: "",
            contract_signed_at: "",
            deal_number: "",
            channel_name: "",
            highlands_postage: "",
            email: "",
            plateform_fee: "",
            address: "",
            account_manager: "",
            category: "",
            subcategory: "",
            gross_revenue: "",
            redeemed_units: "",
            refunded_units: "",
            refund_rate: "",
            auv: "",
            signed_by_supplier_name: "",
            signed_by_customer_name: "",
            start_date: "",
            end_date: "",
            deal_title: "",
            dealDocs: [],
            dealItems: [],
            dealItemsRate: [],
            fileDocument: null,
        });
        return {form};
    },
    data() {
        return {
            form1: this.$inertia.form({
                id: "",
                product_id: "",
                product_title: "",
                link: "",
                product_code: "",
            }),
            form2: this.$inertia.form({
                id: "",
                deal_price: "",
                plateform_fee: "",
                highlands_postage: "",
                standard_postage: "",
                market_fee_percentage_rate: "",
                standard_incremental_unit_fee: "",
                deal_cap: "",
                start_date: "",
                end_date: "",
            }),
            form3: this.$inertia.form({
                id: "",
                title: "",
                description: "",
                file: null,
            }),
            dealDocs: this.deals ? this.deals.documents : [],
            dealItems: this.deals ? this.deals.deal_products : [],
            dealItemsRate: this.deals ? this.deals.deal_product_rates : [],
        };
    },

    beforeMount() {
        console.log(this.dealDocs, "kasjldfkjlkasfd");
        if (this.deals) {
            document.title = process.env.MIX_APP_NAME + " - Edit Deal";
            this.form.deal_cap = this.dealItemsRate.deal_cap;
        } else {
            document.title = process.env.MIX_APP_NAME + " - Add Deal";
        }
        if (this.deals) {
            this.update = true;
            let data = this.deals;
            Object.assign(data, {
                _method: "PUT",
            });
            this.form = this.$inertia.form(data);
        }
    },
    methods: {
        create(id) {
            var product_name = this.products.find(
                (product) => product.id === this.form1.product_id
            );
            if (id) {
                var deal_item = this.dealItems.find((dealItem) => dealItem.id === id);
                deal_item.product_id = this.form1.product_id;
                deal_item.product_name = product_name.name;
                deal_item.product_title = this.form1.product_title;
                deal_item.link = this.form1.link;
                deal_item.product_code = this.form1.product_code;
            } else {
                let obj = {};
                obj.id = Math.random().toString(36).substr(2, 9);
                obj.product_id = this.form1.product_id;
                obj.product_name = product_name.name;
                obj.product_title = this.form1.product_title;
                obj.link = this.form1.link;
                obj.product_code = this.form1.product_code;
                this.dealItems.push(obj);
                console.log(this.dealItems);
            }
        },

        addDealItem() {
            this.form1 = this.$inertia.form({
                product_id: "",
                product_title: "",
                product_code: "",
                link: "",
            });
        },

        addDealDocument() {
            this.errorses = [];
            this.errorItem = [];
            this.form3 = this.$inertia.form({
                title: "",
                file: "",
                description: "",
            });
        },

        editDealItem(id) {
            var deal_item = this.dealItems.find((dealItem) => dealItem.id === id);
            this.form1 = this.$inertia.form({
                id: deal_item.id,
                product_id: deal_item.product_id,
                product_title: deal_item.product_title,
                product_code: deal_item.product_code,
                link: "",
            });
        },

        deleteDealProduct(id) {
            let deal_item = this.dealItems.find((deal_item) => deal_item.id == id);
            if (!deal_item.deal_id) {
                this.dealItems = this.dealItems.filter(function (item) {
                    return item.id !== id;
                });
            } else {
                this.dealItems = this.dealItems.filter(function (item) {
                    return item.id !== id;
                });
                this.form1.delete(route("deal.product.delete", deal_item.id));
            }
        },

        createDocuments(id) {
            if (id) {
                let deal_docs = this.dealDocs.find(dealDoc => dealDoc.id == id);
                console.log(deal_docs, 'test');
                let file = {};
                file = this.form3.file
                this.files = file;
                deal_docs.title = this.form3.title;
                deal_docs.files = this.files ? this.files : deal_docs.files;
                deal_docs.file = 'a a a a a a a a a a a a' + (this.files ? this.files : deal_docs.files);
                deal_docs.description = this.form3.description;
            } else {
                if (!this.form3.title) {
                    this.docError = [];
                    this.docError.push("Title is required.");
                    event.stopPropagation();
                } else if (!this.form3.file) {
                    this.docError = [];
                    this.docError.push("Document is required.");
                    event.stopPropagation();
                }
                let doc = {};
                let file = {};
                doc.id = Math.random().toString(36).substr(2, 9)
                doc.title = this.form3.title
                file = this.form3.file
                this.files = file
                doc.files = this.files
                doc.file = ('a a a a a a a a a a a a' + this.files[0].name)
                doc.description = this.form3.description
                this.dealDocs.push(doc);
                console.log(this.dealDocs);
            }

        },

        editDealDoc(id) {
            let deal_docs = this.dealDocs.find(dealDoc => dealDoc.id == id);
            console.log(deal_docs);
            this.form3 = this.$inertia.form({
                id: deal_docs.id,
                title: deal_docs.title,
                file: deal_docs.file,
                description: deal_docs.description,
            });
        },

        createRate(id) {
            var product_name = this.products.find(
                (product) => product.id === this.form2.product_id
            );
            if (id) {
                var deal_item_rate = this.dealItemsRate.find(
                    (dealItemRate) => dealItemRate.id === id
                );
                deal_item_rate.id = id;
                deal_item_rate.deal_price = this.form2.deal_price;
                deal_item_rate.deal_product_id = this.form2.product_id;
                deal_item_rate.plateform_fee = this.form2.plateform_fee;
                deal_item_rate.standard_postage = this.form2.standard_postage;
                deal_item_rate.highlands_postage = this.form2.highlands_postage;
                deal_item_rate.market_fee_percentage_rate = this.form2.market_fee_percentage_rate;
                deal_item_rate.standard_incremental_unit_fee = this.form2.standard_incremental_unit_fee;
                deal_item_rate.deal_cap = this.form2.deal_cap;
                deal_item_rate.start_date = this.form2.start_date;
                deal_item_rate.end_date = this.form2.end_date;
            } else {
                let obj = {};
                obj.id = Math.random().toString(36).substr(2, 9);
                obj.deal_price = this.form2.deal_price;
                obj.product_id = this.form2.product_id;
                obj.dealProduct = product_name.name;
                obj.plateform_fee = this.form2.plateform_fee;
                obj.standard_postage = this.form2.standard_postage;
                obj.highlands_postage = this.form2.highlands_postage;
                obj.market_fee_percentage_rate = this.form2.market_fee_percentage_rate;
                obj.standard_incremental_unit_fee = this.form2.standard_incremental_unit_fee;
                obj.deal_cap = this.form2.deal_cap;
                obj.start_date = this.form2.start_date;
                obj.end_date = this.form2.end_date;
                this.dealItemsRate.push(obj);
            }
        },

        addDealItemRate() {
            this.form2 = this.$inertia.form({
                deal_price: "",
                plateform_fee: "",
                standard_postage: "",
                highlands_postage: "",
                market_fee_percentage_rate: "",
                standard_incremental_unit_fee: "",
                product_id: "",
                start_date: "",
                end_date: "",
            });
        },

        editDealItemRate(id) {
            var deal_item_rate = this.dealItemsRate.find(
                (dealItemRate) => dealItemRate.id === id
            );
            var deal_item = this.dealItems.find(
                (dealItem) => dealItem.id === deal_item_rate.deal_product_id
            );
            this.form2 = this.$inertia.form({
                id: deal_item_rate.id,
                deal_price: deal_item_rate.deal_price,
                plateform_fee: deal_item_rate.plateform_fee,
                product_id: deal_item.product_id,
                standard_postage: deal_item_rate.standard_postage,
                highlands_postage: deal_item_rate.highlands_postage,
                market_fee_percentage_rate: deal_item_rate.market_fee_percentage_rate,
                standard_incremental_unit_fee: deal_item_rate.standard_incremental_unit_fee,
                deal_cap: deal_item_rate.deal_cap,
                start_date: deal_item_rate.start_date,
                end_date: deal_item_rate.end_date
            });
            return this.form2;
        },

        deleteDealItemRate(id) {
            let deal_item_rate = this.dealItemsRate.find(
                (dealItemRate) => dealItemRate.id == id
            );
            if (!deal_item_rate.deal_product_id) {
                this.dealItemsRate = this.dealItemsRate.filter(function (rate) {
                    return rate.id !== id;
                });
            } else {
                this.form2.delete(route("deal.product.rate.delete", id));
                this.dealItemsRate = this.dealItemsRate.filter(function (rate) {
                    return rate.id !== id;
                });
            }
        },

        submit() {
            if (this.update) {
                this.form.post(route("deals.update", this.deals.id));
            } else {
                this.form.dealItems = this.dealItems;
                this.form.dealItemsRate = this.dealItemsRate;
                this.form.post("/erp/deals");
            }
        },
        selectFromParentComponent1() {
            this.item = this.options[0];
        },
    },
};
</script>

<style scoped>
.line {
    border-top: 1px dashed #c7cfd6;
    width: 100%;
}

#modal-body-sec {
    height: 400px;
    overflow-y: auto !important;
}

</style>
