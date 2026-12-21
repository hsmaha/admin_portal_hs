<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Registration Receipt</title>
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f8f9fa;
    }
    .container {
      max-width: 750px;
      margin: 0 auto;
      background: #ffffff;
      border: 1px solid #ddd;
      border-radius: 6px;
      overflow: hidden;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .banner img {
      width: 100%;
      height: auto;
      display: block;
    }
    .header {
      text-align: center;
      padding: 20px 0 10px;
    }
    .header img {
      width: 280px;
    }
    .content {
      padding: 20px 30px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
      font-size: 14px;
    }
    th {
      background-color: #b6c9d3;
    }
    .text-right {
      text-align: right;
    }
    .totals {
      margin-top: 20px;
    }
    .totals td {
      border: none;
      font-size: 14px;
      padding: 5px 0;
    }
    .footer {
      font-size: 13px;
      color: #555;
      padding: 20px 30px;
      border-top: 1px solid #ddd;
    }
    hr {
      border: 0;
      border-top: 1px solid #999;
      width: 150px;
      margin-top: 40px;
    }
    @media (max-width: 600px) {
      .content, .footer {
        padding: 15px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <!-- Full width banner -->
    <!-- <div class="banner">
      <img src="https://hsconsultants.net/assets/images/adminhead.jpg" alt="Mentorship ICE 2025 Banner">
    </div> -->

    <!-- Company Logo -->
    <div class="header">
      <img src="https://www.hsconsultants.net/images/logo.png?6972b7cbb7653ebdd9c2b67d1927e9d8" alt="HS Consultants Logo">
    </div>

    <!-- Receipt Details -->
    <div class="content">
      <table>
        <tr>
          <td><strong>Receipt</strong></td>
          <td class="text-right"><strong>Invoice No:</strong> 00000006</td>
        </tr>
        <tr>
          <td>Name: Ritak Roshan kumar</td>
          <td class="text-right"><strong>Invoice Date:</strong> 16/12/2025</td>
        </tr>
        <tr>
          <td>Mentorship ICE 2025 (22-27 December 2025)</td>
          <td></td>
        </tr>
      </table>

      <!-- Details Table -->
      <table>
        <thead>
          <tr>
            <th>Description</th>
            <th>Date</th>
            <th class="text-right">Amount</th>
            <th>Created By</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Registration Fee</td>
            <td>15-12-2025</td>
            <td class="text-right">3,000</td>
            <td>Sara Iqbal</td>
          </tr>
        </tbody>
      </table>

      <!-- Totals -->
      <table class="totals">
        <tr>
          <td class="text-right"><strong>Total Fees:</strong></td>
          <td class="text-right">6,000</td>
        </tr>
        <tr>
          <td class="text-right"><strong>Total Discount:</strong></td>
          <td class="text-right">3000</td>
        </tr>
        <tr>
          <td class="text-right"><strong>After Discount:</strong></td>
          <td class="text-right"><strong>3,000</strong></td>
        </tr>
      </table>

      <!-- Signature -->
     <table class="totals" border="0" style="margin-top:40px; width:100%;">
  <tr>
    <td style="width:80%;"></td>
    <td style="text-align:center; width:20%;">
      <div style="border-top:1px solid #000; width:150px; margin:0 auto;"></div>
      <p style="margin-top:5px;">Received By</p>
    </td>
  </tr>
</table>

    </div>

    <!-- Footer Note -->
    <div class="footer">
      This is a computer-generated receipt. Amount received is non-refundable.  
      The information contained in this document is computer generated and holds no legal validity.  
      <br><br>
      Thank you for acquiring our services. For any feedback or queries, write to us at  
      <a href="mailto:contact@hsconsultants.net">contact@hsconsultants.net</a>.
    </div>
  </div>

</body>
</html>
