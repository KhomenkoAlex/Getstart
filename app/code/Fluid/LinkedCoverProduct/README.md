# Fluid_HyvaMiniCartDropdown Module

The Fluid_HyvaMiniCartDropdown module allows customers to enable dropdown view of the minicart block instead of default sidebar view for Hyva theme.

## Dependencies

You can find a list of modules in the require section of the `composer.json` file located in the
same directory as this `README.md` file.

## Important Preconditions

To enable this module properly customer should already have Hyva theme installed on the project and created child theme for Hyva with the next directive in the `tailwind.config.js` file: 
```
module.exports = hyvaModules.mergeTailwindConfig({
  content: [
    '../../../../../../../app/code/**/*.phtml'
  ]
});
 ```
It requires to exclude app/code/ .phtml files from purge.
