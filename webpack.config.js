const defaultConfig = require("@wordpress/scripts/config/webpack.config");
const path = require("path");

const { CleanWebpackPlugin } = require("clean-webpack-plugin");
const CopyWebpackPlugin = require("copy-webpack-plugin");
const ZipPlugin = require("zip-webpack-plugin");

// Compiles the JS / SCSS sources from `assets/` into `dist/`
const buildConfig = {
  ...defaultConfig,
  entry: {
    // SDL Block Scripts
    //
    // Note: Index will import style.scss, edit.js and icon.js too -> webpack will compile this
    "blocks/sdl/index": "./assets/blocks/sdl/index.js",
    // Frontend search for the downloads list (block and shortcode)
    "blocks/sdl/view": "./assets/blocks/sdl/view.js",

    // Adminpanel
    "admin/admin-styles": "./assets/admin/admin.scss",
    "admin/admin-scripts": "./assets/admin/admin.js",
  },
  output: {
    path: path.resolve(__dirname, "dist"),
    filename: "[name].js",
  },
};

// Files and folders shipped in the plugin zip
const PACKAGE_FILES = [
  "admin",
  "blocks",
  "dist",
  "languages",
  "lists",
  "setup",
  "templates",
  "readme.txt",
  "neofix_sdl.php",
];

// Bundles the already built plugin into `build/simple-downloads-list.zip`
const packageConfig = {
  mode: "production",
  entry: {}, // No compilation needed
  output: {
    path: path.resolve(__dirname, "build/release"),
    filename: "[name].js", // Placeholder
  },
  plugins: [
    // 1. Clean the release folder
    new CleanWebpackPlugin(),

    // 2. Copy the plugin files into the release folder
    new CopyWebpackPlugin({
      patterns: PACKAGE_FILES.map((file) => ({
        from: path.resolve(__dirname, file),
        to: file,
      })),
    }),

    // 3. Bundle everything into a ZIP
    new ZipPlugin({
      // Directory where the zip file is saved
      path: path.resolve(__dirname, "build"),
      filename: "simple-downloads-list.zip",
      // Root folder inside the zip file
      pathPrefix: "simple-downloads-list",
    }),
  ],
};

// `npm run package` builds first, then calls this config with `--env package`
module.exports = (env) => (env && env.package ? packageConfig : buildConfig);
