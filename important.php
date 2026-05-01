<!DOCTYPE html>
<html lang="en">

<head>
  <title>GICW | Government Islamia Postgraduate College for Women Eid Gah Road, Faisalabad.</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

  <style>
    /* Gradient header for modal */
    .modal-header {
      background: linear-gradient(90deg, #02113b, #ff6f61);
      color: white;
      border-bottom: none;
      border-radius: 8px 8px 0 0;
    }

    .modal-header h5 {
      font-size: 18px;
      margin: 0 auto;
      font-weight: bold;
    }

    /* Modal content rounded corners and shadow */
    .modal-content {
      border-radius: 10px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
      overflow: hidden;
    }

    /* List styling */
    .modal-body ol {
      margin-left: 20px;
      font-size: 16px;
      line-height: 2;
    }

    .modal-body ol li {
      margin-bottom: 10px;
    }

    .modal-body ol li a {
      text-decoration: none;
      color: #02113b;
      font-weight: 600;
      transition: color 0.3s, transform 0.2s;
    }

    .modal-body ol li a:hover {
      color: #ff6f61;
      transform: scale(1.05);
    }

    /* Close button color */
    .modal-header .close span {
      color: white;
      font-size: 24px;
    }

    /* Modal footer button styling */
    .modal-footer .btn {
      background-color: #02113b;
      color: white;
      font-weight: bold;
      border-radius: 5px;
      transition: background 0.3s;
    }

    .modal-footer .btn:hover {
      background-color: #ff6f61;
    }
  </style>
</head>

<body>

  <div class="modal fade in" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="display: block; padding-right: 17px;">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h5 class="modal-title important" id="exampleModalLabel">Important</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="modal-body">
          <ol>
            <li>📘 <a target="_blank" href="Prospectus.php">Prospectus</a></li>
            <li>📝 <a target="_blank" href="Admission.php">Admission</a></li>
            <li>📅 <a target="_blank" href="https://gcuf.edu.pk/wp-content/uploads/2020/09/Datesheet-Govt-AffColl-BS-8th-2020-09-20-2.pdf">Online Exams Datesheet</a></li>
          </ol>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- JS to show modal -->
  <script>
    $(document).ready(function () {
      $('#exampleModal').modal('show');
    });
  </script>

</body>
</html>
