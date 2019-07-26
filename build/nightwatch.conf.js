const path = require('path');
const rootPath = path.join(__dirname, '../');
const pathParts = rootPath.split('/');
const domain = pathParts[pathParts.length - 2];

module.exports = {
  "src_folders": ["nightwatch/tests"],
  "page_objects_path": "nightwatch/pages",

  "webdriver": {
    "start_process": true,
    "server_path": "node_modules/.bin/chromedriver",
    "port": 9515,
    "log_path": false
  },

  "test_settings": {
    "default": {
      "desiredCapabilities": {
        "browserName": "chrome",
        "chromeOptions": {
          "args": [
            "--headless",
            "--verbose",
            "--no-sandbox",
            "--url-base=/wd/hub"
          ]
        }
      },
      "launch_url": `http://${domain}.dev2.shogo.ru`,
      "output_folder": false
    }
  }
}
