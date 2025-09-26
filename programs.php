      

 <!DOCTYPE html>
<html>
<head>
    <title>Our Programs - SIWS College</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .program-link {
            color: #d35400;
            cursor: pointer;
        }
        .program-details {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ccc;
            display: none;
        }
    </style>
</head>
<body>

    <h1>Our Programs</h1>
    <nav>
        <a href="index.php">Home</a> |
        <a href="programs.php">Programs</a> |
        <a href="about.php">About</a> |
        <a href="contact.php">Contact</a> |
        <a href="student_login.php">Student Login</a> |
        <a href="admin_login.php">College Login</a>
    </nav>

    <h2>Undergraduate Program</h2>
    <ul>
        <li><span class="program-link" data-program="bsc">B.Sc</span></li>
        <li><span class="program-link" data-program="bcom">B.Com</span></li>
        <li><span class="program-link" data-program="ba">B.A</span></li>
        <li><span class="program-link" data-program="bsc_it">B.Sc (Information Technology)</span></li>
        <li><span class="program-link" data-program="bsc_cs">B.Sc (Computer Science)</span></li>
    </ul>

    <h2>Postgraduate Program</h2>
    <ul>
        <li><span class="program-link" data-program="msc">M.Sc</span></li>
        <li><span class="program-link" data-program="mcom">M.Com</span></li>
        <li><span class="program-link" data-program="ma">M.A</span></li>
    </ul>

    <div class="program-details" id="program-details"></div>

    <script>
        var programData = {
            'bsc': {
                'Fees': '₹50,000 per year',
                'Subjects': 'Physics, Chemistry, Mathematics, English',
                'Duration': '3 Years'
            },
            'bcom': {
                'Fees': '₹45,000 per year',
                'Subjects': 'Accounting, Business Law, Economics, Business Studies',
                'Duration': '3 Years'
            },
            'ba': {
                'Fees': '₹40,000 per year',
                'Subjects': 'History, Political Science, Sociology, English',
                'Duration': '3 Years'
            },
            'bsc_it': {
                'Fees': '₹55,000 per year',
                'Subjects': 'Programming, Web Development, Database Management',
                'Duration': '3 Years'
            },
            'bsc_cs': {
                'Fees': '₹60,000 per year',
                'Subjects': 'Algorithms, Computer Architecture, Software Engineering',
                'Duration': '3 Years'
            },
            'msc': {
                'Fees': '₹70,000 per year',
                'Subjects': 'Advanced Physics, Advanced Chemistry, Research Methodology',
                'Duration': '2 Years'
            },
            'mcom': {
                'Fees': '₹65,000 per year',
                'Subjects': 'Advanced Accounting, Finance Management, Taxation',
                'Duration': '2 Years'
            },
            'ma': {
                'Fees': '₹60,000 per year',
                'Subjects': 'History, Political Science, Sociology',
                'Duration': '2 Years'
            }
        };

        $('.program-link').click(function() {
            var programKey = $(this).data('program');
            var details = programData[programKey];
            
            $('#program-details').html(
                '<h3>Program Details</h3>' +
                '<strong>Fees:</strong> ' + details.Fees + '<br>' +
                '<strong>Subjects:</strong> ' + details.Subjects + '<br>' +
                '<strong>Duration:</strong> ' + details.Duration
            ).slideDown();
        });
    </script>

</body>
</html>
