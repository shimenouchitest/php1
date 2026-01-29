<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>アンケート</title>

<style>
  body {
    background-color: #f2f4f8;
    font-family: Arial, sans-serif;
  }

  .box {
    width: 400px;
    background: white;
    padding: 30px;
    margin: 100px auto;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
  }

  h1 {
    text-align: center;
  }

  input[type="text"] {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    border-radius: 5px;
    border: 1px solid #ccc;
  }

  input[type="submit"] {
    width: 100%;
    padding: 10px;
    background: #6a5acd;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
  }

  input[type="submit"]:hover {
    background: #5941c9;
  }
</style>

</head>
<body>

<div class="box">
  <h1>アンケート入力</h1>

  <form action="send.php" method="post">
    お名前
    <input type="text" name="name">

    Email
    <input type="text" name="email">

    好きなスポーツ
    <input type="text" name="sport">

    <input type="submit" value="送信">
  </form>
</div>

</body>
</html>
