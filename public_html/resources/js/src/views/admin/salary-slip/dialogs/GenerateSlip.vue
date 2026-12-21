<template>
  <div>
    <div class="text-center mt-4 pt-4 mb-4">
      <img src="@assets/images/logo/header.png" width="100%" />
      <!-- <header/> -->
    </div>
    <!-- <h2 class="text-center mt-4 mb-4 pt-4">HS CONSULTANTS (PVT) LTD.</h2> -->
    <h4 class="text-center myhead">
      <b>SALARY SLIP FOR THE MONTH OF {{ this.previousMonth.toUpperCase() }}</b>
    </h4>
    <div class="vx-row mt-4 pt-4">
      <!-- <div class="grid-item vx-col md:w-1/6 w-full">myy</div>
      <div class="grid-item vx-col md:w-1/6 w-full">hello</div> -->
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div><b>Employee ID:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>{{ this.userID }}</div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div class="mt-2"><b>Status:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        {{ this.ustatus }}
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div class="mt-2"><b>Extra Leaves:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>
          {{ this.exleavesTaken }}
          <!-- <vs-input
            v-model="exleavesTaken"
            class="w-full"
            placeholder="Enter Extra Leaves"
            name="exleavesTaken"
          />  -->
        </div>
      </div>
    </div>

    <div class="vx-row">
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div class="mt-2"><b>Employee Name:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>
          <vs-select
            v-model="username"
            class="w-full select-large"
            placeholder="Select Counselor"
            autocomplete
          >
            <vs-select-item
              v-for="(counselor, index) in counselors"
              :key="index"
              :value="counselor"
              :text="counselor.first_name + ' ' + counselor.last_name"
              class="w-full"
            />
          </vs-select>
        </div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div class="mt-2"><b>Month Days:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>
          {{ this.monthDays }}
          <!-- <vs-input
            v-model="monthDays"
            class="w-full"
            placeholder="Enter Days"
            name="monthDays"
          /> -->
        </div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div class="mt-2"><b>Leaves Taken:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>
          {{ this.leavesTaken }}
          <!-- <vs-input
            v-model="leavesTaken"
            class="w-full"
            placeholder="Enter Leaves Taken"
            name="leavesTaken"
          /> -->
        </div>
      </div>
    </div>

    <div class="vx-row">
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div><b>Designation:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>{{ this.desig }}</div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div class="mt-2"><b>Lates:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>
          {{ this.lates }}
          <!-- <vs-input
            v-model="lates"
            class="w-full"
            placeholder="Enter Lates"
            name="lates"
          /> -->
        </div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div class="mt-2"><b>Leaves Allowed:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>
          {{ this.allowLeave }}
          <!-- <vs-input
            v-model="allowLeave"
            class="w-full"
            placeholder="Enter Allowed Leaves"
            name="allowLeave"
          /> -->
        </div>
      </div>
    </div>

    <div class="vx-row">
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div><b>Bank Account # :</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>{{ this.bankTitle }}</div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div class="mt-2"><b>Half Days:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>
          {{ this.halfDays }}
          <!-- <vs-input
            v-model="halfDays"
            class="w-full"
            placeholder="Enter Half Days"
            name="halfDays"
          /> -->
        </div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div class="mt-2"><b>Balance Leaves:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>
          {{ this.balanceLeave }}
          <!-- <vs-input
            v-model="balanceLeave"
            class="w-full"
            placeholder="Enter Balance Leaves"
            name="balanceLeave"
          /> -->
        </div>
      </div>
    </div>

    <div class="vx-row myhead">
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div><b>Bank Name:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>{{ this.BankName }}</div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div class="mt-2"><b>Present Days:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>
          {{ this.presentDays }}
          <!-- <vs-input
            v-model="presentDays"
            class="w-full"
            placeholder="Enter Present Days"
            name="presentDays"
          /> -->
        </div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div class="mt-2"><b>Pay Days:</b></div>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4 mb-2">
        <div>
          {{ this.payDays }}
          <!-- <vs-input
            v-model="payDays"
            class="w-full"
            placeholder="Enter Pay Days"
            name="payDays"
          /> -->
        </div>
      </div>
    </div>

    <div class="vx-row">
      <div class="vx-col md:w-1/3 sm:w-1/2 w-full mt-4 mb-2 firstCol">
        <div>
          <table class="w-full">
            <thead>
              <tr class="table-row">
                <th class="w-full">
                  <h5><b>Salary</b></h5>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td style="float: left">
                  <h6 class="ml-2 mt-4 mb-4"><b>Account</b></h6>
                </td>
                <td style="float: right">
                  <h6 class="mr-2 mt-4 mb-4"><b>Amount</b></h6>
                </td>
              </tr>

              <tr>
                <td style="float: left"><h6 class="ml-2 mb-4 mt-4">Basic Salary</h6></td>
                <td style="float: right">
                  <h6 class="mr-2 mb-4">{{ this.uSalary }}</h6>
                </td>
              </tr>

              <tr>
                <td style="float: left"><h6 class="ml-2 mt-4">Medical Allowance</h6></td>
                <td style="float: right">
                  <div class="mr-2">
                    {{ this.medicalAllowance }}
                    <!-- <vs-input
                      v-model="medicalAllowance"
                      class="w-full"
                      placeholder="Enter Medical Allowance"
                      name="medicalAllowance"
                    /> -->
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <!-- <div class="bottom-element">
          <hr />
          <table class="w-full">
            <tr class="pl-2 pr-2">
              <td style="float: left">
                <h6 class="ml-2 mb-4 mt-4"><b>Gross Salary</b></h6>
              </td>
              <td class="mr-2 mb-4" style="float: right"><b>xxx</b></td>
            </tr>
          </table>
        </div> -->
      </div>
      <div class="vx-col md:w-1/3 sm:w-1/2 w-full mt-4 mb-2 firstCol">
        <table class="w-full">
          <thead>
            <tr class="table-row">
              <th class="w-full">
                <h5><b>Earnings</b></h5>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr class="ml-2 mr-2 mt-4 mb-4">
              <td style="float: left">
                <h6 class="ml-2 mt-4 mb-4"><b>Account</b></h6>
              </td>
              <td style="float: right">
                <h6 class="mr-2 mt-4 mb-4"><b>Amount</b></h6>
              </td>
            </tr>

            <!-- -------------------------------------------------earnings list start---------------------------------------- -->
            <tr class="ml-2 mr-2 mb-4">
              <td style="float: left">
                <h6 class="ml-2 mb-4 mt-4">Special Allowance</h6>
              </td>
              <td style="float: right">
                <div class="mr-2 mb-4">
                  {{ this.specialAllowance }}
                  <!-- <vs-input
                    v-model="specialAllowance"
                    class="w-full"
                    placeholder="Enter Special Allowance"
                    name="specialAllowance"
                  /> -->
                </div>
              </td>
            </tr>
            <tr class="ml-2 mr-2 mb-4">
              <td style="float: left"><h6 class="ml-2 mb-4">Incentives</h6></td>
              <td style="float: right">
                <h6 class="mr-2 mb-4">{{ this.uIncentive }}</h6>
              </td>
            </tr>
            <tr class="ml-2 mr-2 mb-4">
              <td style="float: left"><h6 class="ml-2 mb-4 mt-4">Commission</h6></td>
              <td style="float: right">
                <div class="mr-2 mb-4">
                  {{ this.Usercommission }}
                  <!-- <vs-input
                    v-model="Usercommission"
                    class="w-full"
                    placeholder="Enter Commission"
                    name="Usercommission"
                  />  -->
                </div>
              </td>
            </tr>
            <tr class="ml-2 mr-2 mb-4">
              <td style="float: left"><h6 class="ml-2 mb-4 mt-4">Annual Bonus</h6></td>
              <td style="float: right">
                <div class="mr-2 mb-4">
                  {{ this.annualBonus }}
                  <!-- <vs-input
                    v-model="annualBonus"
                    class="w-full"
                    placeholder="Enter Annual Bonus"
                    name="annualBonus"
                  /> -->
                </div>
              </td>
            </tr>
            <tr class="ml-2 mr-2 mb-4">
              <td style="float: left"><h6 class="ml-2 mb-4 mt-4">Miscellaneous</h6></td>
              <td style="float: right">
                <div class="mr-2 mb-4">
                  {{ this.misc }}
                  <!-- <vs-input
                    v-model="misc"
                    class="w-full"
                    placeholder="Enter Miscellaneous"
                    name="misc"
                  /> -->
                </div>
              </td>
            </tr>
            <!-- <hr />
            <tr class="pl-2 pr-2">
              <td style="float: left">
                <h6 class="ml-2 mb-4 mt-4"><b>Total Earnings</b></h6>
              </td>
              <td class="mr-2 mb-4" style="float: right"><b>xxx</b></td>
            </tr> -->
            <!-- -------------------------------------------------earnings list end---------------------------------------- -->
          </tbody>
        </table>
      </div>
      <div
        class="vx-col md:w-1/3 w-full mt-4 mb-2 firstCol"
        :class="{ 'sm:hidden': true, 'md:block': true }"
      >
        <table class="w-full">
          <thead>
            <tr class="table-row">
              <th class="w-full">
                <h5><b>Deductions</b></h5>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr class="pl-2 pr-2">
              <td style="float: left">
                <h6 class="ml-2 mt-4 mb-4"><b>Account</b></h6>
              </td>
              <td style="float: right">
                <h6 class="mr-2 mt-4 mb-4"><b>Amount</b></h6>
              </td>
            </tr>
            <!-- -------------------------------------------------Deductions list start---------------------------------------- -->
            <tr class="pl-2 pr-2">
              <td style="float: left"><h6 class="ml-2 mb-4 mt-4">Income Tax (Monthly)</h6></td>
              <td style="float: right">
                <div class="mr-2 mb-4">
                  <vs-input
                    v-model="incomeTax"
                    class="w-full"
                    placeholder="Enter Income Tax"
                    name="incomeTax"
                  />
                </div>
              </td>
            </tr>
            <tr class="pl-2 pr-2">
              <td style="float: left"><h6 class="ml-2 mb-4 mt-4">Loan Recovery</h6></td>
              <td style="float: right">
                <div class="mr-2 mb-4">
                  {{ this.loanRecovery }}
                  <!-- <vs-input
                    v-model="loanRecovery"
                    class="w-full"
                    placeholder="Enter Loan Recovery"
                    name="loanRecovery"
                  /> -->
                </div>
              </td>
            </tr>
            <tr class="pl-2 pr-2">
              <td style="float: left"><h6 class="ml-2 mb-4 mt-4">Late Arrival</h6></td>
              <td style="float: right">
                <div class="mr-2 mb-4">
                  {{ this.lateArival }}
                  <!-- <vs-input
                    v-model="lateArival"
                    class="w-full"
                    placeholder="Enter Late Arrival Deduction"
                    name="lateArival"
                  /> -->
                </div>
              </td>
            </tr>
            <tr class="pl-2 pr-2">
              <td style="float: left">
                <h6 class="ml-2 mb-4 mt-4">Leaves</h6>
              </td>
              <td style="float: right">
                <div class="mr-2 mb-4">
                  {{ this.totalLeavesD }}
                  <!-- <vs-input
                    v-model="totalLeavesD"
                    class="w-full"
                    placeholder="Enter Leaves Deduction"
                    name="totalLeavesD"
                  /> -->
                </div>
              </td>
            </tr>
            <tr class="pl-2 pr-2">
              <td style="float: left">
                <h6 class="ml-2 mb-4 mt-4">Registration Refund</h6>
              </td>
              <td style="float: right">
                <div class="mr-2 mt-4">
                  {{ this.regisRefund }}
                  <!-- <vs-input
                    v-model="regisRefund"
                    class="w-full"
                    placeholder="Enter Registration Refund"
                    name="regisRefund"
                  /> -->
                </div>
              </td>
            </tr>
            <tr class="pl-2 pr-2">
              <td style="float: left">
                <h6 class="ml-2 mb-4 mt-4">Extra Deductions</h6>
              </td>
              <td style="float: right">
                <div class="mr-2 mt-4">
                  {{ this.extradeduct }}
                  <!-- <vs-input
                    v-model="regisRefund"
                    class="w-full"
                    placeholder="Enter Registration Refund"
                    name="regisRefund"
                  /> -->
                </div>
              </td>
            </tr>
            <!-- <hr />
            <tr class="pl-2 pr-2">
              <td style="float: left">
                <h6 class="ml-2 mb-4 mt-4"><b>Total Deductions</b></h6>
              </td>
              <td class="mr-2 mb-4" style="float: right"><b>xxx</b></td>
            </tr> -->
            <!-- -------------------------------------------------Deductions list end---------------------------------------- -->
          </tbody>
        </table>
      </div>
    </div>
    <div class="vx-row">
      <div class="vx-col md:w-1/3 sm:w-1/2 w-full">
        <table class="w-full">
          <tr class="pl-2 pr-2">
            <td style="float: left">
              <h6 class="ml-2 mb-4"><b>Gross Salary</b></h6>
            </td>
            <td class="mr-2 mb-4" style="float: right">
              <b>{{ this.grossSalary }}</b>
            </td>
          </tr>
        </table>
      </div>
      <div class="vx-col md:w-1/3 sm:w-1/2 w-full">
        <table class="w-full">
          <tr class="pl-2 pr-2">
            <td style="float: left">
              <h6 class="ml-2 mb-4"><b>Total Earnings</b></h6>
            </td>
            <td class="mr-2 mb-4" style="float: right">
              <b>{{ this.totalEarnings }}</b>
            </td>
          </tr>
        </table>
      </div>
      <div class="vx-col md:w-1/3 sm:w-1/2 w-full">
        <table class="w-full">
          <tr class="pl-2 pr-2">
            <td style="float: left">
              <h6 class="ml-2 mb-4"><b>Total Deductions</b></h6>
            </td>
            <td class="mr-2 mb-4" style="float: right">
              <b>{{ this.totalDeduct }}</b>
            </td>
          </tr>
        </table>
      </div>
    </div>
    <div v-if="userID" class="vx-row">
      <div class="vx-col md:w-1/2 w-full mt-4 mb-2 firstCol">
        <table class="w-full">
          <thead>
            <tr class="table-row">
              <th class="w-full" colspan="2">
                <h5><b>Income Tax Summary</b></h5>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="2" style="text-align: left">
                <h6 class="ml-2 mt-4 mb-2">{{ taxYear }}</h6>
              </td>
            </tr>
            <tr>
              <td style="text-align: left"><h6 class="ml-2 mb-2 mt-2">Annual Tax</h6></td>
              <td style="text-align: right">
                <div class="mr-2 mb-2" style="max-width: 180px; margin-left: auto">
                  <vs-input v-model="annualTax" class="w-full" placeholder="Annual Tax" />
                </div>
              </td>
            </tr>
            <tr>
              <td style="text-align: left">
                <h6 class="ml-2 mb-2 mt-2">Deducted before this month</h6>
              </td>
              <td style="text-align: right">
                <h6 class="mr-2">{{ fmt(taxPaidBefore) }}</h6>
              </td>
            </tr>
            <tr>
              <td style="text-align: left">
                <h6 class="ml-2 mb-2 mt-2">Deducted this year (incl. this slip)</h6>
              </td>
              <td style="text-align: right">
                <h6 class="mr-2">{{ fmt(taxYtd) }}</h6>
              </td>
            </tr>
            <tr>
              <td style="text-align: left">
                <h6 class="ml-2 mb-4 mt-2"><b>Remaining Tax</b></h6>
              </td>
              <td style="text-align: right">
                <h6 class="mr-2 mb-4">
                  <b>{{ fmt(taxRemaining) }}</b>
                </h6>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="mt-4">
      <label>
        <input type="checkbox" v-model="isChecked" />
        Not applied for Loan
      </label>
    </div>
    <div v-if="!isChecked" class="vx-row">
      <div class="vx-col md:w-1/3 sm:w-1/2 w-full mt-4 mb-2">
        <table class="w-full">
          <thead>
            <tr class="table-row">
              <th class="w-full">
                <h5><b>Loan</b></h5>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr class="pl-2 pr-2">
              <td style="float: left">
                <h6 class="ml-2 mt-4 mb-4"><b>Account</b></h6>
              </td>
              <td style="float: right">
                <h6 class="mr-2 mt-4 mb-4"><b>Amount</b></h6>
              </td>
            </tr>

            <!-- -------------------------------------------------Loan list start---------------------------------------- -->
            <tr class="pl-2 pr-2">
              <td style="float: left"><h6 class="ml-2 mb-4 mt-4">Loan Period</h6></td>
              <td style="float: right">
                <div class="mr-2 mb-4">
                  {{ this.loanPeriod }}
                  <!-- <flat-pickr
                    v-model="loanPeriod"
                    :config="pickerConfig"
                    class="w-full"
                    label="Date"
                    placeholder="Date"
                    @on-change="LoanDateRange"
                  /> -->
                </div>
              </td>
            </tr>
            <tr class="pl-2 pr-2">
              <td style="float: left"><h6 class="ml-2 mb-4 mt-4">Loan Amount</h6></td>
              <td style="float: right">
                <div class="mr-2 mb-4">
                  {{ this.loanAmmount }}
                  <!-- <vs-input
                    v-model="loanAmmount"
                    class="w-full"
                    placeholder="Enter Loan Amount"
                    name="loanAmmount"
                  /> -->
                </div>
              </td>
            </tr>
            <tr class="pl-2 pr-2">
              <td style="float: left"><h6 class="ml-2 mb-4 mt-4">Loan Recovered</h6></td>
              <td style="float: right">
                <div class="mr-2 mb-4">
                  {{ this.loanRecover }}
                  <!-- <vs-input
                    v-model="loanRecover"
                    class="w-full"
                    placeholder="Enter Loan Recovered"
                    name="loanRecover"
                  /> -->
                </div>
              </td>
            </tr>
            <hr />
            <tr class="pl-2 pr-2">
              <td style="float: left">
                <h6 class="ml-2 mb-4 mt-4"><b>Balance Amount</b></h6>
              </td>
              <td class="mr-2 mb-4" style="float: right">
                <b>{{ this.balanceLoan }}</b>
              </td>
            </tr>
            <!-- -------------------------------------------------Loan list end---------------------------------------- -->
          </tbody>
        </table>
      </div>
    </div>
    <hr />

    <!-- -----------------------------------------------------------remarks start---------------------------------------- -->
    <div v-if="SaveDone" class="mt-4 mb-4">
      <vs-button class="mt-4 mb-4" @click="saveSalary()" style="float: right"
        >Save</vs-button
      >
    </div>
    <div v-if="RemarksDone">
      <div class="vx-row">
        <div class="vx-col md:w-1/2 sm:w-1/2 w-full mt-4 mb-2"></div>
        <div class="vx-col md:w-1/2 sm:w-1/2 w-full mt-4 mb-2 firstCol">
          <div>
            <table class="w-full">
              <thead>
                <tr class="table-row">
                  <th class="w-full">
                    <h5><b>Remarks</b></h5>
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="float: left">
                    <h6 class="ml-2 mb-4 mt-4">Gross Salary</h6>
                  </td>
                  <td style="float: right">
                    <h6 class="mr-2 mb-4 mt-4">{{ this.grossSalary }}</h6>
                  </td>
                </tr>
                <tr>
                  <td style="float: left">
                    <h6 class="ml-2 mb-4 mt-4">Total Earnings</h6>
                  </td>
                  <td style="float: right">
                    <h6 class="mr-2 mb-4">{{ this.totalEarnings }}</h6>
                  </td>
                </tr>
                <tr>
                  <td style="float: left">
                    <h6 class="ml-2 mb-4 mt-4">Total Deductions</h6>
                  </td>
                  <td style="float: right">
                    <h6 class="mr-2 mb-4">{{ this.totalDeduct }}</h6>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <!-- -----------------------------------------------------------remarks total start---------------------------------------- -->

      <div class="vx-row">
        <div class="vx-col md:w-1/2 sm:w-1/2 w-full mt-4 mb-2"></div>
        <div class="vx-col md:w-1/2 sm:w-1/2 w-full mt-4 mb-2 firstCol">
          <table class="w-full">
            <tr class="pl-2 pr-2">
              <td style="float: left">
                <h6 class="ml-2 mb-4"><b>Net Salary</b></h6>
              </td>
              <td class="mr-2 mb-4" style="float: right">
                <b>{{ this.netSalary }}</b>
              </td>
            </tr>
          </table>
        </div>
      </div>
      <div class="mt-4 mb-4">
        <vs-button class="mt-4 mb-4" @click="SlipEmail()" style="float: right"
          >Genarate Slip</vs-button
        >
      </div>
    </div>
    <div class="text-center mt-4 pt-4 mb-4">
      <img src="@assets/images/logo/footer.png" width="100%" />
      <!-- <footer/> -->
    </div>
    <vs-popup title="" :active.sync="dialogVisible" @close="closeDialog()">
      <p>Kindly fill all required fields</p>
      <div class="mt-4 mb-4">
        <vs-button
          color="primary"
          class="mt-4 mb-4"
          @click="closeDialog()"
          style="float: right"
          >OK</vs-button
        >
      </div>
    </vs-popup>
  </div>
  <!-- <vs-dialog v-model="dialogVisible">
    <template #header>
      <!-- Dialog header content (optional) -
      Kindly fill all required fields
    </template>

    <template #footer>
      <!-- Dialog footer content 
      <vs-button color="primary" @click="closeDialog">OK</vs-button>
    </template>
  </vs-dialog> -->
</template>
<script>
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import Header from "../../../../layouts/components/SalLogo";
import Footer from "../../../../layouts/components/SalFooter";

export default {
  components: {
    Header,
    Footer,
    // ExportExcel,
    flatPickr,
  },
  data() {
    return {
      incUID: "",
      counselors: [],
      username: "",
      email: "",
      userID: "",
      bankTitle: "",
      BankName: "",
      desig: "",
      ustatus: "Paid",
      monthDays: "",
      exleavesTaken: "",
      leavesTaken: "",
      lates: "",
      allowLeave: 2,
      halfDays: "",
      balanceLeave: "",
      presentDays: "",
      payDays: "",
      currentDate: new Date(),
      previousMonth: "month",
      salaryMonth: "",
      annualTax: 0,
      taxPaidBefore: 0,
      taxYear: "",
      pickerConfig: {
        mode: "range",
        dateFormat: "Y-m-d",
      },
      medicalAllowance: 0,
      specialAllowance: 0,
      uIncentive: 0,
      Usercommission: "",
      annualBonus: "",
      misc: "",
      incomeTax: "",
      loanRecovery: "",
      lateArival: "",
      totalLeavesD: "",
      proviFund: "",
      loanPeriod: "",
      loanAmmount: "",
      loanRecover: "",
      RemarksDone: false,
      SaveDone: true,
      grossSalary: 0,
      totalEarnings: 0,
      totalDeduct: 0,
      loanBalance: 0,
      isChecked: false,
      netSalary: 0,
      dialogVisible: false,
      balanceLoan: "",
      uSalary: 0,
      regisRefund: 0,
      extradeduct: 0,
    };
  },
  computed: {
    taxYtd() {
      return Number(this.taxPaidBefore || 0) + Number(this.incomeTax || 0);
    },
    taxRemaining() {
      return Math.max(0, Number(this.annualTax || 0) - this.taxYtd);
    },
  },
  mounted() {
    this.EmployeeList();
    this.getPreviousMonth();
  },
  watch: {
    username() {
      this.userID = this.username.emp_id;
      this.incUID = this.username.user_id;
      this.desig = this.username.designation;
      this.bankTitle = this.username.acc_num;
      this.BankName = this.username.bank_name;
      this.email = this.username.email;
      console.log("my select", this.username);
      this.RemarksDone = false;
      this.SaveDone = true;
      this.grossSalary = 0;
      this.totalEarnings = 0;
      this.totalDeduct = 0;
      this.netSalary = 0;
      this.balanceLoan = 0;
      this.UserIncentive();
      this.UserSalary();
      this.UserAttendance();
      this.UserLoan();
      this.getUAllow();
      this.getUBonus();
      this.getFloorCom();
      this.getMiscAllow();
      this.getRegisRefund();
      this.getExtraDeduct();
    },
    isChecked() {
      console.log("check hoa", this.isChecked);
      if (this.isChecked === true) {
        this.loanAmmount = 0;
        this.loanRecovery = 0;
        this.loanRecover = "";
        this.loanPeriod = "";
      }
    },
  },
  methods: {
    EmployeeList() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/employeeList`)
        .then((response) => {
          console.log(response.data.data);
          this.counselors = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    getPreviousMonth() {
      // Get the current date
      let currentDate = new Date();

      // Subtract one month from the current date (day 1 first, so 31 March -> February, not 3 March)
      currentDate.setDate(1);
      currentDate.setMonth(currentDate.getMonth() - 1);
      this.salaryMonth =
        currentDate.getFullYear() + "-" + String(currentDate.getMonth() + 1).padStart(2, "0");

      // Update the previousMonth data property
      this.previousMonth = currentDate.toLocaleString("default", {
        month: "long",
        year: "numeric",
      });
    },
    LoanDateRange(date) {
      this.initialQuery = {};
      if (date.length > 1) {
        const start_date = moment(date[0]).format("MM/DD/YYYY");
        const end_date = moment(date[1]).format("MM/DD/YYYY");
      }
    },
    UserIncentive() {
      axios.get(`/api/admin/UserIncTotal/${this.incUID}`).then((response) => {
        this.uIncentive = response.data.data;
        console.log("user Incentive", response.data.data);
      });
    },
    UserSalary() {
      axios
        .get(`/api/admin/getEmpSal/${this.userID}`, { params: { month: this.salaryMonth } })
        .then((response) => {
          const sal = response.data.data[0];
          if (!sal) {
            this.uSalary = 0;
            this.incomeTax = 0;
            this.annualTax = 0;
            this.taxPaidBefore = 0;
            this.ToasterFailed("No salary added for this employee.");
            return;
          }
          // salary/tax that applied in the slip month (respects increment history)
          this.uSalary = sal.basic_salary;
          this.incomeTax = sal.income_tax_deduction;
          this.annualTax = sal.annual_tax;
          this.taxPaidBefore = sal.tax_paid_before;
          this.taxYear = sal.tax_year;
        });
    },
    UserAttendance() {
      axios.get(`/api/admin/getAttendance/${this.userID}`).then((response) => {
        this.exleavesTaken = response.data.data[0].extra_leaves;
        this.monthDays = response.data.data[0].month_days;
        this.leavesTaken = response.data.data[0].total_absents;
        this.lates = response.data.data[0].total_lates;
        this.halfDays = response.data.data[0].total_half_days;
        this.balanceLeave = response.data.data[0].balance_leaves;
        this.presentDays = response.data.data[0].total_present_days;
        this.payDays = response.data.data[0].total_pay_days;
        this.lateArival = response.data.data[0].total_penalty;
        this.totalLeavesD = response.data.data[0].total_leaves_deduc;
        this.allowLeave = 2;
        console.log("user attendance", response);
      });
    },
    UserLoan() {
      axios.get(`/api/admin/getUserloan/${this.userID}`).then((response) => {
        this.uloan = response.data.data;
        console.log("uloan", this.uloan);
        if (this.uloan == 0) {
          console.log("if chala loan");
          this.isChecked = true;
        } else {
          console.log("else chala loan");
          this.isChecked = false;
          this.loanPeriod = this.uloan.loan_period;
          this.loanAmmount = this.uloan.loan_amount;
          this.loanRecover = this.uloan.recovered_amount + this.uloan.recovery_amount;
          this.loanRecovery = this.uloan.recovery_amount;
        }
        console.log("user loan", response);
      });
    },
    getUAllow() {
      axios.get(`/api/admin/getUAllow/${this.userID}`).then((response) => {
        // this.uSalary = response;
        // console.log("allowance", response.data.data.allow_type);
        if (response.data.data.length != 0) {
          console.log("allow if chala");
          response.data.data.map((item) => {
            console.log("allowance", item.allow_type);
            if (item.allow_type === "Medical Allowance") {
              this.medicalAllowance = item.allowance;
            } else if (item.allow_type === "Special Allowance") {
              this.specialAllowance = item.allowance;
            }
            // item.allow_type Medical Allowance Special Allowance
          });
        } else {
          console.log("allow else chala");
          this.medicalAllowance = 0;
          this.specialAllowance = 0;
        }
      });
    },
    getUBonus() {
      axios.get(`/api/admin/getUBonus/${this.userID}`).then((response) => {
        // this.uSalary = response;
        console.log("bonus", response.data.data);
        if (response.data.data.length != 0) {
          console.log("bonus if chala");
          this.annualBonus = response.data.data[0].bonus;
        } else {
          console.log("bonus else chala");
          this.annualBonus = 0;
        }
      });
    },
    getFloorCom() {
      axios.get(`/api/admin/getFloorCom/${this.incUID}`).then((response) => {
        // this.uSalary = response;
        console.log("floor com", response.data.data);

        console.log("floor if chala");
        this.Usercommission = response.data.data;
      });
    },
    getMiscAllow() {
      axios.get(`/api/admin/getMiscAllow/${this.userID}`).then((response) => {
        // this.uSalary = response;
        console.log("misc com", response.data.data);

        // console.log("floor if chala");
        this.misc = response.data.data;
      });
    },
    getRegisRefund() {
      axios.get(`/api/admin/getURegisRefund/${this.userID}`).then((response) => {
        // this.uSalary = response;
        console.log("regis refund", response.data.data);
        this.regisRefund = response.data.data;
        // console.log("floor if chala");
        // this.misc = response.data.data;
      });
    },
    getExtraDeduct() {
      axios.get(`/api/admin/getExtraDeduct/${this.userID}`).then((response) => {
        // this.uSalary = response;
        console.log("regis refund", response.data.data);
        this.extradeduct = response.data.data;
      });
    },
    saveSalary() {
      console.log("username:", typeof this.username, this.username);
      console.log("email:", typeof this.email, this.email);
      console.log("userID:", typeof this.userID, this.userID);
      console.log("bankTitle:", typeof this.bankTitle, this.bankTitle);
      console.log("BankName:", typeof this.BankName, this.BankName);
      console.log("desig:", typeof this.desig, this.desig);
      console.log("ustatus:", typeof this.ustatus, this.ustatus);
      console.log("monthDays:", typeof this.monthDays, this.monthDays);
      console.log("leavesTaken:", typeof this.leavesTaken, this.leavesTaken);
      console.log("lates:", typeof this.lates, this.lates);
      console.log("allowLeave:", typeof this.allowLeave, this.allowLeave);
      console.log("halfDays:", typeof this.halfDays, this.halfDays);
      console.log("balanceLeave:", typeof this.balanceLeave, this.balanceLeave);
      console.log("presentDays:", typeof this.presentDays, this.presentDays);
      console.log("payDays:", typeof this.payDays, this.payDays);
      console.log(
        "medicalAllowance:",
        typeof this.medicalAllowance,
        this.medicalAllowance
      );
      console.log(
        "specialAllowance:",
        typeof this.specialAllowance,
        this.specialAllowance
      );
      console.log("Usercommission:", typeof this.Usercommission, this.Usercommission);
      console.log("annualBonus:", typeof this.annualBonus, this.annualBonus);
      console.log("misc:", typeof this.misc, this.misc);
      console.log("incomeTax:", typeof this.incomeTax, this.incomeTax);
      console.log("loanRecovery:", typeof this.loanRecovery, this.loanRecovery);
      console.log("lateArival:", typeof this.lateArival, this.lateArival);
      console.log("totalLeavesD:", typeof this.totalLeavesD, this.totalLeavesD);
      console.log("regisRefund:", typeof this.regisRefund, this.regisRefund);
      console.log("extradeduct", typeof this.extradeduct, this.extradeduct);

      // if (
      //   this.username != "" &&
      //   this.email != "" &&
      //   this.userID != "" &&
      //   this.bankTitle != "" &&
      //   this.BankName != "" &&
      //   this.desig != "" &&
      //   this.ustatus != "" &&
      //   this.monthDays != "" &&
      //   this.leavesTaken != "" &&
      //   this.lates != "" &&
      //   this.allowLeave != "" &&
      //   this.halfDays != "" &&
      //   this.balanceLeave != "" &&
      //   this.presentDays != "" &&
      //   this.payDays != "" &&
      //   this.medicalAllowance !== undefined &&
      //   this.medicalAllowance !== null &&
      //   this.specialAllowance !== undefined &&
      //   this.specialAllowance !== null &&
      //   this.Usercommission !== undefined &&
      //   this.annualBonus !== undefined &&
      //   this.misc !== undefined &&
      //   this.Usercommission !== null &&
      //   this.annualBonus !== null &&
      //   this.misc !== null &&
      //   this.incomeTax !=
      //     // !== null &&
      //     // this.loanRecovery
      //     "" &&
      //   this.loanRecovery !== undefined &&
      //   this.loanRecovery !== null &&
      //   this.lateArival !== undefined &&
      //   this.lateArival !== null &&
      //   this.totalLeavesD !== undefined &&
      //   this.totalLeavesD !== null
      // &&
      // this.lateArival != "" &&
      // this.totalLeavesD != "" &&
      // this.regisRefund != ""
      // ) {
      console.log("if chala save");
      this.grossSalary = parseInt(this.uSalary) + parseInt(this.medicalAllowance);
      this.totalEarnings =
        parseInt(this.specialAllowance) +
        parseInt(this.uIncentive) +
        parseInt(this.Usercommission) +
        parseInt(this.annualBonus) +
        parseInt(this.misc);
      this.totalDeduct =
        parseInt(this.incomeTax) +
        parseInt(this.loanRecovery) +
        parseInt(this.lateArival) +
        parseInt(this.totalLeavesD) +
        parseInt(this.regisRefund) +
        parseInt(this.extradeduct);
      this.netSalary =
        parseInt(this.grossSalary) +
        parseInt(this.totalEarnings) -
        parseInt(this.totalDeduct);
      if (this.loanAmmount != 0) {
        this.balanceLoan = parseInt(this.loanAmmount) - parseInt(this.loanRecover);
      }
      this.RemarksDone = true;
      this.SaveDone = false;
      // } else {
      //   console.log("else chala");
      //   this.dialogVisible = true;
      // }
    },
    SlipEmail() {
      this.$vs.dialog({
        type: "confirm",
        color: "success",
        title: "Confirm Email",
        text: "You are about to email this Salary Slip to " + this.email,
        accept: this.generateEmail,
        acceptText: "Confirm",
      });
    },
    generateEmail() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/generateSalSlip`, {
          username: this.username,
          email: this.email,
          userID: this.userID,
          bankTitle: this.bankTitle,
          BankName: this.BankName,
          desig: this.desig,
          ustatus: "Paid",
          monthDays: this.monthDays,
          exleavesTaken: this.exleavesTaken,
          leavesTaken: this.leavesTaken,
          lates: this.lates,
          allowLeave: this.allowLeave,
          halfDays: this.halfDays,
          balanceLeave: this.balanceLeave,
          presentDays: this.presentDays,
          payDays: this.payDays,
          medicalAllowance: this.medicalAllowance,
          specialAllowance: this.specialAllowance,
          uIncentive: this.uIncentive,
          Usercommission: this.Usercommission,
          annualBonus: this.annualBonus,
          misc: this.misc,
          incomeTax: this.incomeTax,
          annualTax: this.annualTax,
          loanRecovery: this.loanRecovery,
          lateArival: this.lateArival,
          totalLeavesD: this.totalLeavesD,
          regisRefund: this.regisRefund,
          loanPeriod: this.loanPeriod,
          loanAmmount: this.loanAmmount,
          loanRecover: this.loanRecover,
          grossSalary: this.grossSalary,
          totalEarnings: this.totalEarnings,
          totalDeduct: this.totalDeduct,
          netSalary: this.netSalary,
          balanceLoan: this.balanceLoan,
          uSalary: this.uSalary,
          extradeduct: this.extradeduct,
        })
        .then((response) => {
          console.log(response);
          this.ToasterSuccess(response.data.message);
          this.isChecked = false;
          this.RemarksDone = false;
          this.SaveDone = true;
          this.username = "";
          this.email = "";
          this.userID = "";
          this.bankTitle = "";
          this.BankName = "";
          this.desig = "";
          this.monthDays = "";
          this.exleavesTaken = "";
          this.leavesTaken = "";
          this.lates = "";
          this.allowLeave = "";
          this.halfDays = "";
          this.balanceLeave = "";
          this.presentDays = "";
          this.payDays = "";
          this.medicalAllowance = "";
          this.specialAllowance = "";
          this.uIncentive = 0;
          this.Usercommission = "";
          this.annualBonus = "";
          this.misc = "";
          this.incomeTax = "";
          this.annualTax = 0;
          this.taxPaidBefore = 0;
          this.taxYear = "";
          this.loanRecovery = "";
          this.lateArival = "";
          this.totalLeavesD = "";
          this.regisRefund = "";
          this.loanPeriod = "";
          this.loanAmmount = "";
          this.loanRecover = "";
          this.grossSalary = 0;
          this.totalEarnings = 0;
          this.totalDeduct = 0;
          this.netSalary = 0;
          this.balanceLoan = "";
          this.uSalary = 0;
          this.extradeduct = 0;
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    closeDialog() {
      this.dialogVisible = false;
    },
    fmt(v) {
      return Number(v || 0).toLocaleString();
    },
    ToasterSuccess(message) {
      this.$vs.notify({
        title: "Success",
        text: message,
        color: "success",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-check-circle",
      });
    },
    ToasterFailed(message) {
      this.$vs.notify({
        title: "Failed",
        text: message,
        color: "danger",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-alert-circle",
      });
    },
  },
};
</script>
<style>
.grid-item {
  background-color: #f5f5f5;
  /* padding: 20px; */
  border: 1px solid #ddd;
}
.vs-con-input {
  margin-top: 0px;
}
.myhead {
  margin-bottom: 5rem !important;
}
table {
  width: 100%;
  border-collapse: collapse;
}
.table-row {
  text-align: center;
  border: 1px solid black;
  margin-bottom: 3rem !important;
}

.table-row td {
  margin-top: 2rem !important;
  margin-bottom: 2rem !important; /* Adjust padding as needed */
}
table,
th {
  text-align: center;
}
.bottom-element {
  position: sticky;
  bottom: 0;
  padding: 20px;
  background-color: #f0f0f0; /* Example background color */

  /* Add styles for the bottom element */
}
.firstCol {
  border-bottom: 1px solid black !important; /* Add border to the bottom of each column */
}
</style>
